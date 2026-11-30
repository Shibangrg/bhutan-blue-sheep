<?php

namespace BlueSheep\BusinessManager\Admin;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registers the Business Manager administration menu.
 */
final class AdminMenu
{
    /**
     * Reuse one quotation page instance for request handling and rendering.
     */
    private ?QuotationsPage $quotations_page = null;

    /**
     * Hook suffix for the Notifications admin screen.
     */
    private ?string $notifications_hook = null;

    /**
     * Register administration hooks.
     */
    public function register(): void
    {
        // Instantiate before the admin page begins rendering.
        $this->quotations_page = new QuotationsPage();

        // Register POST handlers before any page output.
        $this->quotations_page->registerSubmissionHandlers();

        // Register the administration menus.
        add_action('admin_menu', [$this, 'registerMenus']);

        // Load screen-specific admin assets.
        add_action('admin_enqueue_scripts', [$this, 'enqueueAssets']);
    }

    /**
     * Register the top-level menu and submenu pages.
     */
    public function registerMenus(): void
    {
        $dashboard_page = new DashboardPage();
        $customers_page = new CustomersPage();
        $enquiries_page = new EnquiriesPage();
        $bookings_page = new BookingsPage();
        $notifications_page = new NotificationsPage();

        // Fallback for direct invocation outside the normal registration flow.
        if (!$this->quotations_page instanceof QuotationsPage) {
            $this->quotations_page = new QuotationsPage();
            $this->quotations_page->registerSubmissionHandlers();
        }

        add_menu_page(
            __('Business Manager', 'blue-sheep-business-manager'),
            __('Business Manager', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-dashboard',
            [$dashboard_page, 'render'],
            'dashicons-businessman',
            25
        );

        add_submenu_page(
            'bsbm-dashboard',
            __('Dashboard', 'blue-sheep-business-manager'),
            __('Dashboard', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-dashboard',
            [$dashboard_page, 'render']
        );

        add_submenu_page(
            'bsbm-dashboard',
            __('Customers', 'blue-sheep-business-manager'),
            __('Customers', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-customers',
            [$customers_page, 'render']
        );

        add_submenu_page(
            'bsbm-dashboard',
            __('Enquiries', 'blue-sheep-business-manager'),
            __('Enquiries', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-enquiries',
            [$enquiries_page, 'render']
        );

        add_submenu_page(
            'bsbm-dashboard',
            __('Quotations', 'blue-sheep-business-manager'),
            __('Quotations', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-quotations',
            [$this->quotations_page, 'render']
        );

        add_submenu_page(
            'bsbm-dashboard',
            __('Bookings', 'blue-sheep-business-manager'),
            __('Bookings', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-bookings',
            [$bookings_page, 'render']
        );

        $notifications_hook = add_submenu_page(
            'bsbm-dashboard',
            __('Notifications', 'blue-sheep-business-manager'),
            __('Notifications', 'blue-sheep-business-manager'),
            'manage_options',
            'bsbm-notifications',
            [$notifications_page, 'render']
        );

        $this->notifications_hook = is_string($notifications_hook)
            ? $notifications_hook
            : null;
    }

    /**
     * Enqueue assets required by specific Business Manager admin pages.
     */
    public function enqueueAssets(string $hook_suffix): void
    {
        if (
            $this->notifications_hook === null
            || $hook_suffix !== $this->notifications_hook
        ) {
            return;
        }

        if (!current_user_can('manage_options')) {
            return;
        }

        wp_enqueue_media();
    }
}