<?php

namespace BlueSheep\BusinessManager\Modules\Notifications;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Manages notification settings, email templates, and approved brochure attachments.
 */
final class NotificationSettingsService
{
    private const OPTION_NAME = 'bsbm_notification_settings';
    private const MAX_ATTACHMENT_BYTES = 10485760; // 10 MB
    private const ALLOWED_MIME_TYPES = [
        'application/pdf',
    ];

    /**
     * Return the default notification configuration.
     *
     * @return array<string, mixed>
     */
    public function getDefaults(): array
    {
        return [
            'enabled' => false,
            'subject' => 'We have received your enquiry',
            'body' => '
                <p>Dear {customer_name},</p>

                <p>Thank you for contacting Bhutan Blue Sheep Tours & Travels.</p>

                <p>We have successfully received your enquiry
                (Reference: {enquiry_reference}) submitted on {enquiry_date}.</p>

                <p>Our team will review your requirements and get back to you.</p>

                <p>Thank you,<br>
                Bhutan Blue Sheep Tours & Travels</p>
            ',
            'brochure_attachment_id' => 0,
        ];
    }

    /**
     * Retrieve saved settings merged with defaults.
     *
     * @return array{
     *     enabled: bool,
     *     subject: string,
     *     body: string,
     *     brochure_attachment_id: int
     * }
     */
    public function getSettings(): array
    {
        $saved_settings = get_option(self::OPTION_NAME, []);

        if (!is_array($saved_settings)) {
            $saved_settings = [];
        }

        $settings = wp_parse_args(
            $saved_settings,
            $this->getDefaults()
        );

        return [
            'enabled' => (bool) $settings['enabled'],
            'subject' => (string) $settings['subject'],
            'body' => (string) $settings['body'],
            'brochure_attachment_id' => max(0, (int) $settings['brochure_attachment_id']),
        ];
    }

    /**
     * Save notification settings.
     *
     * @param array<string, mixed> $settings Submitted settings.
     *
     * @return bool
     */
    public function saveSettings(array $settings): bool
    {
        if (!current_user_can('manage_options')) {
            return false;
        }

        $current_settings = $this->getSettings();

        $enabled = isset($settings['enabled'])
            ? (bool) $settings['enabled']
            : false;

        $subject = isset($settings['subject'])
            && is_string($settings['subject'])
            ? sanitize_text_field($settings['subject'])
            : $current_settings['subject'];

        $body = isset($settings['body'])
            && is_string($settings['body'])
            ? wp_kses_post($settings['body'])
            : $current_settings['body'];

        if ($subject === '' || trim(wp_strip_all_tags($body)) === '') {
            return false;
        }

        $brochure_attachment_id = $current_settings['brochure_attachment_id'];

        if (array_key_exists('brochure_attachment_id', $settings)) {
            if (!is_scalar($settings['brochure_attachment_id']) && $settings['brochure_attachment_id'] !== null) {
                return false;
            }

            $raw_id = trim((string) ($settings['brochure_attachment_id'] ?? '0'));

            if ($raw_id === '' || $raw_id === '0') {
                $brochure_attachment_id = 0;
            } elseif (!ctype_digit($raw_id)) {
                return false;
            } else {
                $brochure_attachment_id = (int) $raw_id;
                $validation = $this->validateAttachmentId($brochure_attachment_id);

                if (!$validation['valid']) {
                    return false;
                }
            }
        }

        $new_settings = [
            'enabled' => $enabled,
            'subject' => $subject,
            'body' => $body,
            'brochure_attachment_id' => $brochure_attachment_id,
        ];

        $existing_raw = get_option(self::OPTION_NAME, null);

        if ($existing_raw === $new_settings) {
            return true;
        }

        return update_option(
            self::OPTION_NAME,
            $new_settings,
            false
        );
    }

    /**
     * Check whether acknowledgement notifications are enabled.
     */
    public function isEnabled(): bool
    {
        $settings = $this->getSettings();

        return $settings['enabled'];
    }

    /**
     * Return the maximum allowed attachment size in bytes.
     */
    public function getMaxAttachmentBytes(): int
    {
        return self::MAX_ATTACHMENT_BYTES;
    }

    /**
     * Validate a WordPress Media Library attachment ID for email use.
     *
     * @param int $attachment_id WordPress attachment post ID (0 means no attachment).
     *
     * @return array{
     *     valid: bool,
     *     error: string|null,
     *     path: string|null,
     *     filename: string|null,
     *     size: int|null,
     *     mime_type: string|null
     * }
     */
    public function validateAttachmentId(int $attachment_id): array
    {
        if ($attachment_id === 0) {
            return [
                'valid' => true,
                'error' => null,
                'path' => null,
                'filename' => null,
                'size' => null,
                'mime_type' => null,
            ];
        }

        if ($attachment_id < 0) {
            return $this->invalidAttachment('Invalid attachment identifier.');
        }

        $post = get_post($attachment_id);

        if (!$post instanceof \WP_Post || $post->post_type !== 'attachment') {
            return $this->invalidAttachment('Selected brochure was not found in the Media Library.');
        }

        $file_path = get_attached_file($attachment_id);

        if (!is_string($file_path) || $file_path === '') {
            return $this->invalidAttachment('Selected brochure does not have an associated file.');
        }

        $real_file_path = realpath($file_path);

        if ($real_file_path === false || !is_file($real_file_path) || !is_readable($real_file_path)) {
            return $this->invalidAttachment('Selected brochure file is missing or unreadable on disk.');
        }

        $upload_dir = wp_get_upload_dir();
        $base_dir = isset($upload_dir['basedir']) && is_string($upload_dir['basedir'])
            ? realpath($upload_dir['basedir'])
            : false;

        if ($base_dir === false) {
            return $this->invalidAttachment('Unable to verify the WordPress uploads directory.');
        }

        $normalized_file = wp_normalize_path($real_file_path);
        $normalized_base = trailingslashit(wp_normalize_path($base_dir));

        if (!str_starts_with($normalized_file, $normalized_base)) {
            return $this->invalidAttachment('Selected brochure must reside inside the WordPress uploads directory.');
        }

        $filename = basename($real_file_path);
        $checked = wp_check_filetype_and_ext($real_file_path, $filename);
        $detected_mime = is_string($checked['type'] ?? null) ? $checked['type'] : '';
        $post_mime = (string) get_post_mime_type($attachment_id);

        if (
            !in_array($detected_mime, self::ALLOWED_MIME_TYPES, true)
            || !in_array($post_mime, self::ALLOWED_MIME_TYPES, true)
        ) {
            return $this->invalidAttachment('Only PDF files are permitted as enquiry brochure attachments.');
        }

        $file_size = filesize($real_file_path);

        if ($file_size === false || $file_size <= 0) {
            return $this->invalidAttachment('Selected brochure file is empty or unreadable.');
        }

        if ($file_size > self::MAX_ATTACHMENT_BYTES) {
            return $this->invalidAttachment(
                sprintf(
                    'Selected brochure exceeds the %s size limit.',
                    size_format(self::MAX_ATTACHMENT_BYTES)
                )
            );
        }

        return [
            'valid' => true,
            'error' => null,
            'path' => $real_file_path,
            'filename' => $filename,
            'size' => $file_size,
            'mime_type' => $detected_mime,
        ];
    }

    /**
     * Retrieve display and status metadata for the currently configured brochure.
     *
     * @return array{
     *     id: int,
     *     title: string,
     *     filename: string,
     *     size: int|null,
     *     size_formatted: string,
     *     valid: bool,
     *     error: string|null
     * }|null
     */
    public function getBrochureAttachmentInfo(): ?array
    {
        $settings = $this->getSettings();
        $attachment_id = $settings['brochure_attachment_id'];

        if ($attachment_id <= 0) {
            return null;
        }

        $validation = $this->validateAttachmentId($attachment_id);
        $title = get_the_title($attachment_id);

        return [
            'id' => $attachment_id,
            'title' => is_string($title) && $title !== '' ? $title : 'Attachment #' . $attachment_id,
            'filename' => $validation['filename'] ?? '',
            'size' => $validation['size'],
            'size_formatted' => $validation['size'] !== null ? (string) size_format($validation['size'], 2) : '',
            'valid' => $validation['valid'],
            'error' => $validation['error'],
        ];
    }

    /**
     * Return verified local file paths ready to pass to NotificationService::sendEmail().
     *
     * @return array<int, string>
     */
    public function getVerifiedAttachments(): array
    {
        $settings = $this->getSettings();
        $attachment_id = $settings['brochure_attachment_id'];

        if ($attachment_id <= 0) {
            return [];
        }

        $validation = $this->validateAttachmentId($attachment_id);

        if (!$validation['valid'] || !is_string($validation['path'])) {
            error_log(
                sprintf(
                    '[BSBM] Skipping invalid brochure attachment #%d: %s',
                    $attachment_id,
                    (string) ($validation['error'] ?? 'Unknown error')
                )
            );

            return [];
        }

        return [$validation['path']];
    }

    /**
     * Restore default templates, clear brochure attachment, and disable notifications.
     *
     * @return bool
     */
    public function resetSettings(): bool
    {
        if (!current_user_can('manage_options')) {
            return false;
        }

        $defaults = $this->getDefaults();
        $existing_raw = get_option(self::OPTION_NAME, null);

        if ($existing_raw === $defaults) {
            return true;
        }

        return update_option(
            self::OPTION_NAME,
            $defaults,
            false
        );
    }

    /**
     * Build a standardized invalid-attachment response.
     *
     * @param string $error Validation error message.
     *
     * @return array{
     *     valid: bool,
     *     error: string|null,
     *     path: string|null,
     *     filename: string|null,
     *     size: int|null,
     *     mime_type: string|null
     * }
     */
    private function invalidAttachment(string $error): array
    {
        return [
            'valid' => false,
            'error' => $error,
            'path' => null,
            'filename' => null,
            'size' => null,
            'mime_type' => null,
        ];
    }
}