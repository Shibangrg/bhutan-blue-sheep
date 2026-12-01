<?php

namespace BlueSheep\BusinessManager\Security;

if (!defined('ABSPATH')) {
    exit;
}

final class NonceManager
{
    public static function create(string $action): string
    {
        return wp_create_nonce($action);
    }

    public static function field(
        string $action,
        string $name = '_wpnonce',
        bool $referer = true,
        bool $echo = true
    ): string {
        return (string) wp_nonce_field($action, $name, $referer, $echo);
    }

    public static function url(
        string $url,
        string $action,
        string $name = '_wpnonce'
    ): string {
        return wp_nonce_url($url, $action, $name);
    }

    public static function verify(string $nonce, string $action): bool
    {
        if ($nonce === '' || $action === '') {
            return false;
        }

        return (bool) wp_verify_nonce($nonce, $action);
    }

    public static function verifyRequest(string $action, string $field = '_wpnonce'): bool
    {
        $raw = null;

        if (isset($_POST[$field])) {
            $raw = $_POST[$field];
        } elseif (isset($_GET[$field])) {
            $raw = $_GET[$field];
        }

        if (!is_string($raw)) {
            return false;
        }

        $nonce = sanitize_text_field(wp_unslash($raw));

        return self::verify($nonce, $action);
    }

    public static function assertRequest(
        string $action,
        string $field = '_wpnonce',
        string $message = ''
    ): void {
        if (self::verifyRequest($action, $field)) {
            return;
        }

        $error_message = $message !== ''
            ? $message
            : __('Security verification failed. Please refresh the page and try again.', 'blue-sheep-business-manager');

        wp_die(
            esc_html($error_message),
            esc_html__('Invalid Security Token', 'blue-sheep-business-manager'),
            ['response' => 403]
        );
    }
}