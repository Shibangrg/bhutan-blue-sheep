<?php

namespace BlueSheep\BusinessManager\Admin;

use BlueSheep\BusinessManager\Modules\Dashboard\DashboardService;
use BlueSheep\BusinessManager\Security\CapabilityManager;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Renders the Business Manager dashboard page using DashboardService.
 */
final class DashboardPage
{
    private DashboardService $service;

    public function __construct(?DashboardService $service = null)
    {
        $this->service = $service ?? new DashboardService();
    }

    public function render(): void
    {
        CapabilityManager::assertCan(CapabilityManager::CAP_VIEW_DASHBOARD);

        $this->enqueueStyles();

        $metrics          = $this->service->getDashboardMetrics();
        $status_counts    = $this->service->getAllStatusCounts();
        $recent_enquiries = $this->service->getRecentEnquiries(5);
        $recent_quotations = $this->service->getRecentQuotations(5);
        $recent_bookings  = $this->service->getRecentBookings(5);
        ?>

        <div class="wrap bsbm-dashboard">

            <h1>
                <?php echo esc_html__('Business Manager Dashboard', 'blue-sheep-business-manager'); ?>
            </h1>

            <p class="bsbm-dashboard-intro">
                <?php echo esc_html__('Monitor your customers, enquiries, quotations and bookings from one place.', 'blue-sheep-business-manager'); ?>
            </p>

            <div class="bsbm-dashboard-grid">
                <?php
                $this->renderMetricCard(
                    __('Total Customers', 'blue-sheep-business-manager'),
                    $metrics['customers'],
                    __('Customer records', 'blue-sheep-business-manager'),
                    'dashicons-groups',
                    'bsbm-card-blue',
                    'admin.php?page=bsbm-customers'
                );

                $this->renderMetricCard(
                    __('Total Enquiries', 'blue-sheep-business-manager'),
                    $metrics['enquiries'],
                    sprintf(
                        /* translators: %d: count of active enquiries */
                        __('%d active enquiries', 'blue-sheep-business-manager'),
                        $metrics['active_enquiries']
                    ),
                    'dashicons-email',
                    'bsbm-card-purple',
                    'admin.php?page=bsbm-enquiries'
                );

                $this->renderMetricCard(
                    __('Total Quotations', 'blue-sheep-business-manager'),
                    $metrics['quotations'],
                    sprintf(
                        /* translators: %d: count of sent quotations */
                        __('%d sent quotations', 'blue-sheep-business-manager'),
                        $metrics['sent_quotations']
                    ),
                    'dashicons-media-document',
                    'bsbm-card-orange',
                    'admin.php?page=bsbm-quotations'
                );

                $this->renderMetricCard(
                    __('Total Bookings', 'blue-sheep-business-manager'),
                    $metrics['bookings'],
                    sprintf(
                        /* translators: %d: count of pending bookings */
                        __('%d pending confirmations', 'blue-sheep-business-manager'),
                        $metrics['pending_bookings']
                    ),
                    'dashicons-calendar-alt',
                    'bsbm-card-green',
                    'admin.php?page=bsbm-bookings'
                );
                ?>
            </div>

            <div class="bsbm-dashboard-section">
                <h2>
                    <?php echo esc_html__('Business Overview', 'blue-sheep-business-manager'); ?>
                </h2>

                <div class="bsbm-dashboard-overview-grid">
                    <div class="bsbm-dashboard-panel">
                        <h3>
                            <?php echo esc_html__('Enquiry Status', 'blue-sheep-business-manager'); ?>
                        </h3>

                        <?php
                        $this->renderStatusList(
                            $status_counts['enquiries'] ?? [],
                            [
                                'new',
                                'under_review',
                                'awaiting_customer_information',
                                'in_quotation',
                                'quoted',
                                'converted',
                                'declined',
                                'closed',
                            ]
                        );
                        ?>

                        <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-enquiries')); ?>">
                            <?php echo esc_html__('Manage Enquiries', 'blue-sheep-business-manager'); ?>
                        </a>
                    </div>

                    <div class="bsbm-dashboard-panel">
                        <h3>
                            <?php echo esc_html__('Quotation Status', 'blue-sheep-business-manager'); ?>
                        </h3>

                        <?php
                        $this->renderStatusList(
                            $status_counts['quotations'] ?? [],
                            [
                                'draft',
                                'sent',
                                'accepted',
                                'declined',
                                'expired',
                            ]
                        );
                        ?>

                        <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-quotations')); ?>">
                            <?php echo esc_html__('Manage Quotations', 'blue-sheep-business-manager'); ?>
                        </a>
                    </div>

                    <div class="bsbm-dashboard-panel">
                        <h3>
                            <?php echo esc_html__('Booking Status', 'blue-sheep-business-manager'); ?>
                        </h3>

                        <?php
                        $this->renderStatusList(
                            $status_counts['bookings'] ?? [],
                            [
                                'pending_confirmation',
                                'confirmed',
                                'in_progress',
                                'completed',
                                'cancelled',
                            ]
                        );
                        ?>

                        <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-bookings')); ?>">
                            <?php echo esc_html__('Manage Bookings', 'blue-sheep-business-manager'); ?>
                        </a>
                    </div>
                </div>
            </div>

            <div class="bsbm-dashboard-section">
                <h2>
                    <?php echo esc_html__('Pending Actions', 'blue-sheep-business-manager'); ?>
                </h2>

                <div class="bsbm-dashboard-pending-grid">
                    <a
                        class="bsbm-pending-card"
                        href="<?php echo esc_url(admin_url('admin.php?page=bsbm-enquiries')); ?>"
                    >
                        <span class="dashicons dashicons-email"></span>
                        <span>
                            <strong><?php echo esc_html((string) $metrics['active_enquiries']); ?></strong>
                            <small><?php echo esc_html__('Active enquiries', 'blue-sheep-business-manager'); ?></small>
                        </span>
                    </a>

                    <a
                        class="bsbm-pending-card"
                        href="<?php echo esc_url(admin_url('admin.php?page=bsbm-quotations')); ?>"
                    >
                        <span class="dashicons dashicons-media-document"></span>
                        <span>
                            <strong><?php echo esc_html((string) $metrics['draft_quotations']); ?></strong>
                            <small><?php echo esc_html__('Draft quotations', 'blue-sheep-business-manager'); ?></small>
                        </span>
                    </a>

                    <a
                        class="bsbm-pending-card"
                        href="<?php echo esc_url(admin_url('admin.php?page=bsbm-bookings')); ?>"
                    >
                        <span class="dashicons dashicons-calendar-alt"></span>
                        <span>
                            <strong><?php echo esc_html((string) $metrics['pending_bookings']); ?></strong>
                            <small><?php echo esc_html__('Bookings awaiting confirmation', 'blue-sheep-business-manager'); ?></small>
                        </span>
                    </a>
                </div>
            </div>

            <div class="bsbm-dashboard-section">
                <div class="bsbm-dashboard-section-heading">
                    <h2><?php echo esc_html__('Recent Enquiries', 'blue-sheep-business-manager'); ?></h2>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-enquiries')); ?>">
                        <?php echo esc_html__('View All', 'blue-sheep-business-manager'); ?>
                    </a>
                </div>
                <?php $this->renderRecentEnquiries($recent_enquiries); ?>
            </div>

            <div class="bsbm-dashboard-section">
                <div class="bsbm-dashboard-section-heading">
                    <h2><?php echo esc_html__('Recent Quotations', 'blue-sheep-business-manager'); ?></h2>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-quotations')); ?>">
                        <?php echo esc_html__('View All', 'blue-sheep-business-manager'); ?>
                    </a>
                </div>
                <?php $this->renderRecentQuotations($recent_quotations); ?>
            </div>

            <div class="bsbm-dashboard-section">
                <div class="bsbm-dashboard-section-heading">
                    <h2><?php echo esc_html__('Recent Bookings', 'blue-sheep-business-manager'); ?></h2>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-bookings')); ?>">
                        <?php echo esc_html__('View All', 'blue-sheep-business-manager'); ?>
                    </a>
                </div>
                <?php $this->renderRecentBookings($recent_bookings); ?>
            </div>

        </div>
        <?php
    }

    private function enqueueStyles(): void
    {
        $plugin_root = dirname(__DIR__, 2);
        $css_path    = $plugin_root . '/assets/css/admin-dashboard.css';

        if (!file_exists($css_path)) {
            return;
        }

        $css_url = plugin_dir_url($plugin_root . '/blue-sheep-business-manager.php') . 'assets/css/admin-dashboard.css';

        wp_enqueue_style(
            'bsbm-admin-dashboard',
            $css_url,
            [],
            (string) filemtime($css_path)
        );
    }

    private function renderMetricCard(
        string $title,
        int $value,
        string $description,
        string $icon,
        string $color_class,
        string $url
    ): void {
        ?>
        <a
            class="bsbm-dashboard-metric <?php echo esc_attr($color_class); ?>"
            href="<?php echo esc_url(admin_url($url)); ?>"
        >
            <div class="bsbm-metric-icon">
                <span class="dashicons <?php echo esc_attr($icon); ?>"></span>
            </div>

            <div class="bsbm-metric-content">
                <span class="bsbm-metric-title"><?php echo esc_html($title); ?></span>
                <strong><?php echo esc_html(number_format_i18n($value)); ?></strong>
                <small><?php echo esc_html($description); ?></small>
            </div>
        </a>
        <?php
    }

    private function renderStatusList(array $counts, array $statuses): void
    {
        ?>
        <ul class="bsbm-status-list">
            <?php foreach ($statuses as $status) : ?>
                <li>
                    <span><?php echo esc_html($this->formatStatus($status)); ?></span>
                    <strong><?php echo esc_html((string) ($counts[$status] ?? 0)); ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    }

    private function renderRecentEnquiries(array $enquiries): void
    {
        if (empty($enquiries)) {
            $this->renderEmptyState(__('No enquiries have been recorded yet.', 'blue-sheep-business-manager'));
            return;
        }
        ?>
        <table class="widefat striped bsbm-dashboard-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Customer', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Enquiry Type', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Status', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Date Received', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Action', 'blue-sheep-business-manager'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($enquiries as $enquiry) : ?>
                    <tr>
                        <td>
                            <strong><?php echo esc_html($enquiry['full_name'] ?? 'Unknown Customer'); ?></strong>
                            <br>
                            <small><?php echo esc_html($enquiry['email'] ?? ''); ?></small>
                        </td>
                        <td><?php echo esc_html($enquiry['enquiry_type'] ?? ''); ?></td>
                        <td><?php $this->renderStatusBadge((string) ($enquiry['status'] ?? '')); ?></td>
                        <td><?php echo esc_html($this->formatDate((string) ($enquiry['created_at'] ?? ''))); ?></td>
                        <td>
                            <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-enquiries&view=' . absint($enquiry['id'] ?? 0))); ?>">
                                <?php esc_html_e('View Details', 'blue-sheep-business-manager'); ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderRecentQuotations(array $quotations): void
    {
        if (empty($quotations)) {
            $this->renderEmptyState(__('No quotations have been created yet.', 'blue-sheep-business-manager'));
            return;
        }
        ?>
        <table class="widefat striped bsbm-dashboard-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Reference', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Customer', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Status', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Last Updated', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Action', 'blue-sheep-business-manager'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quotations as $quotation) : ?>
                    <tr>
                        <td><strong><?php echo esc_html($quotation['reference_number'] ?? ''); ?></strong></td>
                        <td><?php echo esc_html($quotation['full_name'] ?? 'Unknown Customer'); ?></td>
                        <td><?php $this->renderStatusBadge((string) ($quotation['status'] ?? '')); ?></td>
                        <td><?php echo esc_html($this->formatDate((string) ($quotation['updated_at'] ?? ''))); ?></td>
                        <td>
                            <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-quotations&view=' . absint($quotation['id'] ?? 0))); ?>">
                                <?php esc_html_e('View Details', 'blue-sheep-business-manager'); ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderRecentBookings(array $bookings): void
    {
        if (empty($bookings)) {
            $this->renderEmptyState(__('No bookings have been created yet.', 'blue-sheep-business-manager'));
            return;
        }
        ?>
        <table class="widefat striped bsbm-dashboard-table">
            <thead>
                <tr>
                    <th><?php esc_html_e('Booking Reference', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Customer', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Travel Dates', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Status', 'blue-sheep-business-manager'); ?></th>
                    <th><?php esc_html_e('Action', 'blue-sheep-business-manager'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking) : ?>
                    <tr>
                        <td><strong><?php echo esc_html($booking['booking_reference'] ?? ''); ?></strong></td>
                        <td><?php echo esc_html($booking['full_name'] ?? 'Unknown Customer'); ?></td>
                        <td>
                            <?php
                            echo esc_html(
                                $this->formatDateOnly((string) ($booking['travel_start_date'] ?? ''))
                                . ' - '
                                . $this->formatDateOnly((string) ($booking['travel_end_date'] ?? ''))
                            );
                            ?>
                        </td>
                        <td><?php $this->renderStatusBadge((string) ($booking['status'] ?? '')); ?></td>
                        <td>
                            <a href="<?php echo esc_url(admin_url('admin.php?page=bsbm-bookings&view=' . absint($booking['id'] ?? 0))); ?>">
                                <?php esc_html_e('View Details', 'blue-sheep-business-manager'); ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
    }

    private function renderEmptyState(string $message): void
    {
        ?>
        <div class="bsbm-dashboard-empty">
            <?php echo esc_html($message); ?>
        </div>
        <?php
    }

    private function renderStatusBadge(string $status): void
    {
        $class = sanitize_html_class('bsbm-status-' . $status);
        ?>
        <span class="bsbm-status-badge <?php echo esc_attr($class); ?>">
            <?php echo esc_html($this->formatStatus($status)); ?>
        </span>
        <?php
    }

    private function formatStatus(string $status): string
    {
        return ucwords(str_replace('_', ' ', $status));
    }

    private function formatDate(string $date): string
    {
        if ($date === '') {
            return '—';
        }

        $timestamp = strtotime($date . ' UTC');

        if ($timestamp === false) {
            return $date;
        }

        return wp_date(
            get_option('date_format') . ' ' . get_option('time_format'),
            $timestamp
        );
    }

    private function formatDateOnly(string $date): string
    {
        if ($date === '') {
            return '—';
        }

        $timestamp = strtotime($date);

        if ($timestamp === false) {
            return $date;
        }

        return wp_date(get_option('date_format'), $timestamp);
    }
}