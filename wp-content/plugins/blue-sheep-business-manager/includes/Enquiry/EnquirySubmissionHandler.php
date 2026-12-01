<?php

namespace BlueSheep\BusinessManager\Enquiry;

use BlueSheep\BusinessManager\Modules\Notifications\NotificationService;
use BlueSheep\BusinessManager\Security\NonceManager;

if (!defined('ABSPATH')) {
    exit;
}

final class EnquirySubmissionHandler
{
    public function register(): void
    {
        add_action(
            'admin_post_nopriv_bsbm_submit_enquiry',
            [$this, 'handle']
        );

        add_action(
            'admin_post_bsbm_submit_enquiry',
            [$this, 'handle']
        );
    }

    public function handle(): void
    {
        if (
            !isset($_SERVER['REQUEST_METHOD']) ||
            strtoupper((string) $_SERVER['REQUEST_METHOD']) !== 'POST'
        ) {
            $this->redirect('invalid');
        }

        if (!NonceManager::verifyRequest('bsbm_submit_enquiry', 'bsbm_enquiry_nonce')) {
            $this->redirect('expired');
        }

        $rate_limiter = new EnquiryRateLimiter();

        if ($rate_limiter->isLimited()) {
            $this->redirect('rate_limited');
        }

        $rate_limiter->recordAttempt();

        $started_at = $_POST['form_started_at'] ?? '';

        if (
            !is_scalar($started_at) ||
            !ctype_digit((string) $started_at)
        ) {
            $this->redirect('invalid');
        }

        $started_at = (int) $started_at;

        if (
            $started_at <= 0 ||
            $started_at > time() ||
            $started_at < (time() - DAY_IN_SECONDS)
        ) {
            $this->redirect('expired');
        }

        $honeypot = $_POST['website'] ?? '';

        if (
            is_scalar($honeypot) &&
            trim((string) $honeypot) !== ''
        ) {
            $this->redirect('spam');
        }

        $validator = new EnquiryValidator();
        $result = $validator->validate($_POST);

        if (!$result['valid']) {
            $this->redirect('invalid');
        }

        $persistence_service = new EnquiryPersistenceService();
        $save_result = $persistence_service->save($result['data']);

        if (!$save_result['success']) {
            $this->redirect('save_failed');
        }

        $enquiry_id = isset($save_result['enquiry_id'])
            ? (int) $save_result['enquiry_id']
            : 0;
        $recipient = isset($result['data']['email'])
            && is_string($result['data']['email'])
            ? $result['data']['email']
            : '';
        $customer_name = isset($result['data']['full_name'])
            && is_string($result['data']['full_name'])
            ? $result['data']['full_name']
            : '';
        $enquiry_type = isset($result['data']['enquiry_type'])
            && is_string($result['data']['enquiry_type'])
            ? $result['data']['enquiry_type']
            : 'custom_trip';

        $email_sent = false;

        if ($enquiry_id > 0 && $recipient !== '') {
            try {
                $notification_service = new NotificationService();
                $notification_result = $notification_service->sendEnquiryAcknowledgement(
                    $enquiry_id,
                    $recipient,
                    $customer_name
                );

                $email_sent = !empty($notification_result['success']);

                if (
                    !$email_sent
                    && ($notification_result['status'] ?? '') !== 'disabled'
                ) {
                    error_log(
                        sprintf(
                            '[BSBM] Enquiry #%d acknowledgement notification status "%s": %s',
                            $enquiry_id,
                            (string) ($notification_result['status'] ?? 'unknown'),
                            (string) ($notification_result['error'] ?? 'No error detail.')
                        )
                    );
                }
            } catch (\Throwable $exception) {
                error_log(
                    sprintf(
                        '[BSBM] Unexpected acknowledgement notification exception for enquiry #%d: %s',
                        $enquiry_id,
                        $exception->getMessage()
                    )
                );
            }
        }

        $ack_token = wp_generate_password(24, false, false);
        set_transient(
            'bsbm_ack_' . $ack_token,
            [
                'enquiry_id'    => $enquiry_id,
                'customer_name' => $customer_name,
                'email'         => $recipient,
                'enquiry_type'  => $enquiry_type,
                'email_sent'    => $email_sent,
            ],
            5 * MINUTE_IN_SECONDS
        );

        $source = isset($_POST['bsbm_source']) && is_string($_POST['bsbm_source'])
            ? sanitize_key(wp_unslash($_POST['bsbm_source']))
            : 'contact';

        $this->redirect('success', $ack_token, $source);
    }

    private function redirect(string $status, string $ack_token = '', string $source = 'contact'): void
    {
        $allowed_statuses = [
            'invalid',
            'expired',
            'spam',
            'rate_limited',
            'save_failed',
            'success',
        ];

        if (!in_array($status, $allowed_statuses, true)) {
            $status = 'invalid';
        }

        if ($status === 'success' && $source === 'home') {
            $destination = home_url('/');
        } else {
            $contact_page = get_page_by_path(
                'contact-us',
                OBJECT,
                'page'
            );

            $destination = $contact_page instanceof \WP_Post
                ? get_permalink($contact_page)
                : home_url('/contact-us/');
        }

        $args = ['bsbm_enquiry' => $status];

        if ($status === 'success' && $ack_token !== '') {
            $args['bsbm_ack'] = $ack_token;
        }

        $redirect_url = add_query_arg($args, $destination);

        wp_safe_redirect($redirect_url);
        exit;
    }
}