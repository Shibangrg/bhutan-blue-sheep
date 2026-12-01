<?php

namespace BlueSheep\BusinessManager\Security;

if (!defined('ABSPATH')) {
    exit;
}

final class CapabilityManager
{
    public const CAP_MANAGE_BUSINESS      = 'bsbm_manage_business';
    public const CAP_VIEW_DASHBOARD       = 'bsbm_view_dashboard';
    public const CAP_MANAGE_ENQUIRIES     = 'bsbm_manage_enquiries';
    public const CAP_MANAGE_CUSTOMERS     = 'bsbm_manage_customers';
    public const CAP_MANAGE_QUOTATIONS    = 'bsbm_manage_quotations';
    public const CAP_MANAGE_BOOKINGS      = 'bsbm_manage_bookings';
    public const CAP_MANAGE_NOTIFICATIONS = 'bsbm_manage_notifications';

    public static function getAllCapabilities(): array
    {
        return [
            self::CAP_MANAGE_BUSINESS,
            self::CAP_VIEW_DASHBOARD,
            self::CAP_MANAGE_ENQUIRIES,
            self::CAP_MANAGE_CUSTOMERS,
            self::CAP_MANAGE_QUOTATIONS,
            self::CAP_MANAGE_BOOKINGS,
            self::CAP_MANAGE_NOTIFICATIONS,
        ];
    }

    public static function registerCapabilities(): void
    {
        $admin = get_role('administrator');
        if (!$admin) {
            return;
        }

        foreach (self::getAllCapabilities() as $capability) {
            if (!$admin->has_cap($capability)) {
                $admin->add_cap($capability);
            }
        }
    }

    public static function can(string $capability = self::CAP_MANAGE_BUSINESS): bool
    {
        return current_user_can('manage_options') || current_user_can($capability);
    }

    public static function assertCan(
        string $capability = self::CAP_MANAGE_BUSINESS,
        string $message = ''
    ): void {
        if (self::can($capability)) {
            return;
        }

        $error_message = $message !== ''
            ? $message
            : __('You do not have permission to perform this action.', 'blue-sheep-business-manager');

        wp_die(
            esc_html($error_message),
            esc_html__('Access Denied', 'blue-sheep-business-manager'),
            ['response' => 403]
        );
    }
}