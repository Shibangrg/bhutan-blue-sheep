<?php

namespace BlueSheep\BusinessManager\Security;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Centralizes authorization and capability checks for the Business Manager.
 */
final class CapabilityManager
{
    private const DEFAULT_CAPABILITY = 'manage_options';

    /**
     * Return the WordPress capability required to access Business Manager features.
     */
    public function getRequiredCapability(): string
    {
        $capability = apply_filters(
            'bsbm_required_capability',
            self::DEFAULT_CAPABILITY
        );

        if (!is_string($capability) || trim($capability) === '') {
            return self::DEFAULT_CAPABILITY;
        }

        return $capability;
    }

    /**
     * Check whether the current user can access Business Manager screens and actions.
     */
    public function canManageBusiness(): bool
    {
        return current_user_can($this->getRequiredCapability());
    }

    /**
     * Abort the current request with HTTP 403 if the user lacks permission.
     */
    public function assertCanManageBusiness(): void
    {
        if ($this->canManageBusiness()) {
            return;
        }

        wp_die(
            esc_html__(
                'You do not have permission to access this resource.',
                'blue-sheep-business-manager'
            ),
            esc_html__('Forbidden', 'blue-sheep-business-manager'),
            ['response' => 403]
        );
    }
}