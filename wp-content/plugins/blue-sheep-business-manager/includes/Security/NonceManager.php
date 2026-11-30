<?php

namespace BlueSheep\BusinessManager\Security;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Centralizes CSRF nonce generation and verification for the Business Manager.
 */
final class NonceManager
{
    /**
     * Create a WordPress nonce for a given action.
     */
    public function create(string $action): string
    {
        return wp_create_nonce($action);
    }

    /**
     * Generate or output a WordPress hidden nonce field.
     */
    public function field(
        string $action,
        string $field_name = '_wpnonce',
        bool $referer = true,
        bool $echo = true
    ): string {
        return wp_nonce_field($action, $field_name, $referer, $echo);
    }

    /**
     * Verify a raw nonce value against an action.
     */
    public function verify(string $nonce, string $action): bool
    {
        $nonce = sanitize_text_field($nonce);

        if ($nonce === '' || $action === '') {
            return false;
        }

        return wp_verify_nonce($nonce, $action) !== false;
    }

    /**
     * Verify a nonce submitted via HTTP POST.
     */
    public function verifyPost(
        string $action,
        string $field_name = '_wpnonce'
    ): bool {
        if (
            !isset($_POST[$field_name])
            || !is_string($_POST[$field_name])
        ) {
            return false;
        }

        $nonce = wp_unslash($_POST[$field_name]);

        return $this->verify($nonce, $action);
    }

    /**
     * Verify a nonce submitted via HTTP GET.
     */
    public function verifyGet(
        string $action,
        string $field_name = '_wpnonce'
    ): bool {
        if (
            !isset($_GET[$field_name])
            || !is_string($_GET[$field_name])
        ) {
            return false;
        }

        $nonce = wp_unslash($_GET[$field_name]);

        return $this->verify($nonce, $action);
    }

    /**
     * Abort the request with HTTP 403 if the POST nonce is missing or invalid.
     */
    public function assertValidPost(
        string $action,
        string $field_name = '_wpnonce'
    ): void {
        if ($this->verifyPost($action, $field_name)) {
            return;
        }

        $this->abortInvalidNonce();
    }

    /**
     * Abort the request with HTTP 403 if the GET nonce is missing or invalid.
     */
    public function assertValidGet(
        string $action,
        string $field_name = '_wpnonce'
    ): void {
        if ($this->verifyGet($action, $field_name)) {
            return;
        }

        $this->abortInvalidNonce();
    }

    /**
     * Terminate execution on CSRF verification failure.
     */
    private function abortInvalidNonce(): void
    {
        wp_die(
            esc_html__(
                'Security check failed. Please refresh the page and try again.',
                'blue-sheep-business-manager'
            ),
            esc_html__('Forbidden', 'blue-sheep-business-manager'),
            ['response' => 403]
        );
    }
}