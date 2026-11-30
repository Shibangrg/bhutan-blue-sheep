<?php

namespace BlueSheep\BusinessManager\Modules\Notifications;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Coordinates notification creation, concurrency-safe locking, and email delivery.
 */
final class NotificationService
{
    /**
     * Notification repository.
     */
    private NotificationRepository $repository;

    /**
     * Notification settings service.
     */
    private NotificationSettingsService $settings_service;

    /**
     * Notification template renderer.
     */
    private NotificationTemplateRenderer $template_renderer;

    /**
     * Initialize the notification service.
     *
     * @param NotificationRepository|null       $repository
     * @param NotificationSettingsService|null  $settings_service
     * @param NotificationTemplateRenderer|null $template_renderer
     */
    public function __construct(
        ?NotificationRepository $repository = null,
        ?NotificationSettingsService $settings_service = null,
        ?NotificationTemplateRenderer $template_renderer = null
    ) {
        $this->repository = $repository ?? new NotificationRepository();
        $this->settings_service = $settings_service ?? new NotificationSettingsService();
        $this->template_renderer = $template_renderer ?? new NotificationTemplateRenderer();
    }

    /**
     * Send an email and record its delivery result with concurrency protection.
     *
     * Notifications already marked as sent or currently in progress are not sent again.
     *
     * @param string       $event_type          Notification event.
     * @param string       $related_entity_type Related entity type.
     * @param int          $related_entity_id   Related entity ID.
     * @param string       $recipient           Recipient email address.
     * @param string       $subject             Email subject.
     * @param string       $message             Email message.
     * @param array|string $headers             Optional email headers.
     * @param array        $attachments         Optional attachments.
     *
     * @return array<string, mixed>
     */
    public function sendEmail(
        string $event_type,
        string $related_entity_type,
        int $related_entity_id,
        string $recipient,
        string $subject,
        string $message,
        array|string $headers = [],
        array $attachments = []
    ): array {
        $recipient = sanitize_email($recipient);
        $subject = sanitize_text_field($subject);

        if (
            !is_email($recipient)
            || $subject === ''
            || trim($message) === ''
            || $related_entity_id <= 0
            || $event_type === ''
            || $related_entity_type === ''
        ) {
            return [
                'success' => false,
                'status' => 'invalid_request',
                'notification_id' => null,
                'error' => 'Invalid notification details.',
            ];
        }

        $notification_id = $this->repository->create(
            $event_type,
            $related_entity_type,
            $related_entity_id,
            $recipient
        );

        if ($notification_id === false) {
            return [
                'success' => false,
                'status' => 'log_creation_failed',
                'notification_id' => null,
                'error' => 'Unable to create the notification log record.',
            ];
        }

        $notification = $this->repository->getById($notification_id);

        if ($notification === null) {
            return [
                'success' => false,
                'status' => 'log_retrieval_failed',
                'notification_id' => $notification_id,
                'error' => 'Unable to retrieve the notification log record.',
            ];
        }

        if ($notification['delivery_status'] === 'sent') {
            return [
                'success' => true,
                'status' => 'already_sent',
                'notification_id' => $notification_id,
                'error' => null,
            ];
        }

        $claimed = $this->repository->claimForDelivery($notification_id);

        if (!$claimed) {
            $current = $this->repository->getById($notification_id);

            if ($current !== null && $current['delivery_status'] === 'sent') {
                return [
                    'success' => true,
                    'status' => 'already_sent',
                    'notification_id' => $notification_id,
                    'error' => null,
                ];
            }

            return [
                'success' => false,
                'status' => 'in_progress',
                'notification_id' => $notification_id,
                'error' => 'Notification delivery is already in progress.',
            ];
        }

        $valid_attachments = $this->filterAttachments($attachments);
        $sent = false;
        $mail_error = null;

        try {
            $sent = (bool) wp_mail(
                $recipient,
                $subject,
                $message,
                $headers,
                $valid_attachments
            );
        } catch (\Throwable $exception) {
            $sent = false;
            $mail_error = $exception->getMessage();

            error_log(
                sprintf(
                    '[BSBM] Unexpected email delivery error for notification #%d: %s',
                    $notification_id,
                    $mail_error
                )
            );
        }

        $delivery_status = $sent ? 'sent' : 'failed';

        $recorded = $this->repository->finalizeAttempt(
            $notification_id,
            $delivery_status
        );

        if (!$recorded) {
            return [
                'success' => false,
                'status' => 'logging_failed',
                'notification_id' => $notification_id,
                'delivery_success' => $sent,
                'error' => 'Email delivery result could not be recorded.',
            ];
        }

        return [
            'success' => $sent,
            'status' => $delivery_status,
            'notification_id' => $notification_id,
            'error' => $sent
                ? null
                : ($mail_error ?? 'WordPress email delivery failed.'),
        ];
    }

    /**
     * Send the configured automated enquiry acknowledgement email if enabled.
     *
     * @param int    $enquiry_id    Saved enquiry ID.
     * @param string $recipient     Customer email address.
     * @param string $customer_name Customer full name.
     *
     * @return array<string, mixed>
     */
    public function sendEnquiryAcknowledgement(
        int $enquiry_id,
        string $recipient,
        string $customer_name
    ): array {
        if (!$this->settings_service->isEnabled()) {
            return [
                'success' => false,
                'status' => 'disabled',
                'notification_id' => null,
                'error' => null,
            ];
        }

        if ($enquiry_id <= 0) {
            return [
                'success' => false,
                'status' => 'invalid_request',
                'notification_id' => null,
                'error' => 'Invalid enquiry ID.',
            ];
        }

        $settings = $this->settings_service->getSettings();

        $template_data = [
            'customer_name' => sanitize_text_field($customer_name),
            'enquiry_reference' => sprintf('BSB-ENQ-%04d', $enquiry_id),
            'enquiry_date' => wp_date(get_option('date_format')),
        ];

        $rendered = $this->template_renderer->render(
            $settings['subject'],
            $settings['body'],
            $template_data
        );

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
        ];

        $attachments = $this->settings_service->getVerifiedAttachments();

        return $this->sendEmail(
            'enquiry_acknowledgement',
            'enquiry',
            $enquiry_id,
            $recipient,
            $rendered['subject'],
            $rendered['body'],
            $headers,
            $attachments
        );
    }

    /**
     * Send a test email without creating a business notification record.
     *
     * Test emails are deliberately excluded from customer notification
     * history and business-event duplicate prevention.
     *
     * @param string $recipient   Recipient email address.
     * @param string $subject     Email subject.
     * @param string $message     HTML email message.
     * @param array  $attachments Optional verified file paths to attach.
     *
     * @return array<string, mixed>
     */
    public function sendTestEmail(
        string $recipient,
        string $subject,
        string $message,
        array $attachments = []
    ): array {
        $recipient = sanitize_email($recipient);
        $subject = sanitize_text_field($subject);

        if (
            !is_email($recipient)
            || $subject === ''
            || trim($message) === ''
        ) {
            return [
                'success' => false,
                'status' => 'invalid_request',
                'error' => 'A valid recipient, subject and message are required.',
            ];
        }

        $headers = [
            'Content-Type: text/html; charset=UTF-8',
        ];

        $valid_attachments = $this->filterAttachments($attachments);

        $sent = wp_mail(
            $recipient,
            $subject,
            $message,
            $headers,
            $valid_attachments
        );

        return [
            'success' => $sent,
            'status' => $sent ? 'sent' : 'failed',
            'error' => $sent
                ? null
                : 'WordPress could not send the test email. Check the mail configuration.',
        ];
    }

    /**
     * Retrieve notification details.
     *
     * @param int $notification_id Notification ID.
     *
     * @return array<string, mixed>|null
     */
    public function getNotification(int $notification_id): ?array
    {
        return $this->repository->getById($notification_id);
    }

    /**
     * Retrieve notification history for an entity.
     *
     * @param string $entity_type Related entity type.
     * @param int    $entity_id   Related entity ID.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getEntityNotifications(
        string $entity_type,
        int $entity_id
    ): array {
        return $this->repository->getByEntity(
            $entity_type,
            $entity_id
        );
    }

    /**
     * Keep only existing, readable local file paths for wp_mail().
     *
     * @param array $attachments Candidate attachment paths.
     *
     * @return array<int, string>
     */
    private function filterAttachments(array $attachments): array
    {
        $valid = [];

        foreach ($attachments as $path) {
            if (!is_string($path) || $path === '') {
                continue;
            }

            if (is_file($path) && is_readable($path)) {
                $valid[] = $path;
            }
        }

        return array_values(array_unique($valid));
    }
}