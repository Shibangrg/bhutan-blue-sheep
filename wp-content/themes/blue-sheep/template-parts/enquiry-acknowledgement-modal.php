<?php

if (!defined('ABSPATH')) {
    exit;
}

$ack_data = array(
    'enquiry_id'    => 0,
    'customer_name' => '',
    'email'         => '',
    'enquiry_type'  => '',
    'email_sent'    => false,
);

if (isset($_GET['bsbm_ack']) && is_string($_GET['bsbm_ack'])) {
    $token = preg_replace('/[^A-Za-z0-9]/', '', wp_unslash($_GET['bsbm_ack']));
    if ($token !== '') {
        $transient_key = 'bsbm_ack_' . $token;
        $stored        = get_transient($transient_key);
        if (is_array($stored)) {
            $ack_data = array_merge($ack_data, $stored);
            delete_transient($transient_key);
        }
    }
}

$enquiry_id    = absint($ack_data['enquiry_id']);
$customer_name = trim((string) $ack_data['customer_name']);
$first_name    = $customer_name !== '' ? explode(' ', $customer_name)[0] : '';
$email         = sanitize_email((string) $ack_data['email']);
$email_sent    = !empty($ack_data['email_sent']);

$type_labels = array(
    'custom_trip'         => __('Custom Bhutan Trip', 'blue-sheep'),
    'package_reservation' => __('Tour Package Reservation', 'blue-sheep'),
    'general'             => __('General Enquiry', 'blue-sheep'),
);
$enquiry_type_label = $type_labels[$ack_data['enquiry_type']] ?? __('Bhutan Travel Enquiry', 'blue-sheep');

$reference_code = $enquiry_id > 0 ? sprintf('BS-%05d', $enquiry_id) : '';
$contact_links  = function_exists('blue_sheep_get_contact_links') ? blue_sheep_get_contact_links() : array();
$whatsapp_url   = !empty($contact_links['whatsapp_url']) ? $contact_links['whatsapp_url'] : '';
?>

<div
    id="bs-ack-modal"
    class="bs-ack-modal"
    role="dialog"
    aria-modal="true"
    aria-labelledby="bs-ack-modal-title"
    aria-hidden="true"
>
    <div class="bs-ack-modal__backdrop" data-close-ack-modal></div>

    <div class="bs-ack-modal__dialog">
        <button
            type="button"
            class="bs-ack-modal__close"
            data-close-ack-modal
            aria-label="<?php esc_attr_e('Close acknowledgement window', 'blue-sheep'); ?>"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18 6L6 18M6 6l12 12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
            </svg>
        </button>

        <div class="bs-ack-modal__banner">
            <div class="bs-ack-modal__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24">
                    <path d="M20 6L9 17l-5-5" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>

            <span class="bs-ack-modal__eyebrow">
                <?php esc_html_e('ENQUIRY RECEIVED', 'blue-sheep'); ?>
            </span>

            <h2 id="bs-ack-modal-title" class="bs-ack-modal__title">
                <?php
                echo $first_name !== ''
                    ? esc_html(sprintf(__('Thank You, %s', 'blue-sheep'), $first_name))
                    : esc_html__('Thank You for Reaching Out', 'blue-sheep');
                ?>
            </h2>

            <p class="bs-ack-modal__greeting">
                <?php esc_html_e('Kuzu Zangpo La — your Bhutan travel enquiry is safely with our team in Thimphu.', 'blue-sheep'); ?>
            </p>
        </div>

        <div class="bs-ack-modal__body">
            <?php if ($reference_code !== '' || $email !== '') : ?>
                <div class="bs-ack-modal__summary">
                    <?php if ($reference_code !== '') : ?>
                        <div class="bs-ack-modal__meta-item">
                            <span class="bs-ack-modal__meta-label"><?php esc_html_e('Reference', 'blue-sheep'); ?></span>
                            <strong class="bs-ack-modal__meta-value"><?php echo esc_html($reference_code); ?></strong>
                        </div>
                    <?php endif; ?>

                    <div class="bs-ack-modal__meta-item">
                        <span class="bs-ack-modal__meta-label"><?php esc_html_e('Request Type', 'blue-sheep'); ?></span>
                        <strong class="bs-ack-modal__meta-value"><?php echo esc_html($enquiry_type_label); ?></strong>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bs-ack-modal__notice">
                <span class="bs-ack-modal__notice-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path fill="currentColor" d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm0 3.2-8 5-8-5V6l8 5 8-5v1.2Z"/>
                    </svg>
                </span>
                <p>
                    <?php if ($email !== '' && $email_sent) : ?>
                        <?php
                        printf(
                            esc_html__('We have sent a confirmation email and travel information to %s. Please check your inbox or spam folder shortly.', 'blue-sheep'),
                            '<strong>' . esc_html($email) . '</strong>'
                        );
                        ?>
                    <?php elseif ($email !== '') : ?>
                        <?php
                        printf(
                            esc_html__('Our travel specialists have received your details and will reply directly to %s.', 'blue-sheep'),
                            '<strong>' . esc_html($email) . '</strong>'
                        );
                        ?>
                    <?php else : ?>
                        <?php esc_html_e('Our travel specialists have received your details and will respond to you shortly with a tailored plan.', 'blue-sheep'); ?>
                    <?php endif; ?>
                </p>
            </div>

            <ol class="bs-ack-modal__steps">
                <li>
                    <span class="bs-ack-modal__step-num">1</span>
                    <span><?php esc_html_e('Our local Bhutan team reviews your dates, group size, and travel interests.', 'blue-sheep'); ?></span>
                </li>
                <li>
                    <span class="bs-ack-modal__step-num">2</span>
                    <span><?php esc_html_e('We craft a custom itinerary with SDF, visa guidance, and a clear quotation.', 'blue-sheep'); ?></span>
                </li>
                <li>
                    <span class="bs-ack-modal__step-num">3</span>
                    <span><?php esc_html_e('You receive your personalized proposal by email with zero obligation.', 'blue-sheep'); ?></span>
                </li>
            </ol>

            <div class="bs-ack-modal__actions">
                <button type="button" class="bs-ack-modal__btn bs-ack-modal__btn--primary" data-close-ack-modal>
                    <?php esc_html_e('Continue Exploring', 'blue-sheep'); ?>
                </button>

                <?php if ($whatsapp_url !== '') : ?>
                    <a
                        class="bs-ack-modal__btn bs-ack-modal__btn--secondary"
                        href="<?php echo esc_url($whatsapp_url); ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <?php esc_html_e('Chat on WhatsApp', 'blue-sheep'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>