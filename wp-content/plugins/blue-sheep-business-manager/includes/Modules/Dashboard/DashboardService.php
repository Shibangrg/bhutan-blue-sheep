<?php

namespace BlueSheep\BusinessManager\Modules\Dashboard;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Provides read-only summary metrics, status breakdowns, and recent records
 * for the Business Manager admin dashboard.
 */
final class DashboardService
{
    private $wpdb;

    private string $customers_table;
    private string $enquiries_table;
    private string $quotations_table;
    private string $bookings_table;

    public function __construct()
    {
        global $wpdb;

        $this->wpdb = $wpdb;

        $this->customers_table  = $wpdb->prefix . 'bs_customers';
        $this->enquiries_table  = $wpdb->prefix . 'bs_enquiries';
        $this->quotations_table = $wpdb->prefix . 'bs_quotations';
        $this->bookings_table   = $wpdb->prefix . 'bs_bookings';
    }

    /**
     * Retrieve top-level dashboard metric counts.
     *
     * @return array<string, int>
     */
    public function getDashboardMetrics(): array
    {
        $customers  = $this->countRecords($this->customers_table);
        $enquiries  = $this->countRecords($this->enquiries_table);
        $quotations = $this->countRecords($this->quotations_table);
        $bookings   = $this->countRecords($this->bookings_table);

        return [
            'customers'        => $customers,
            'enquiries'        => $enquiries,
            'active_enquiries' => $this->countRecords(
                $this->enquiries_table,
                "WHERE status <> 'closed'"
            ),
            'quotations'       => $quotations,
            'sent_quotations'  => $this->countRecords(
                $this->quotations_table,
                "WHERE status = 'sent'"
            ),
            'draft_quotations' => $this->countRecords(
                $this->quotations_table,
                "WHERE status = 'draft'"
            ),
            'bookings'         => $bookings,
            'pending_bookings' => $this->countRecords(
                $this->bookings_table,
                "WHERE status = 'pending_confirmation'"
            ),
        ];
    }

    /**
     * Retrieve all status breakdowns needed by the dashboard overview panels.
     *
     * @return array{
     *     enquiries: array<string, int>,
     *     quotations: array<string, int>,
     *     bookings: array<string, int>
     * }
     */
    public function getAllStatusCounts(): array
    {
        return [
            'enquiries'  => $this->getStatusCounts($this->enquiries_table),
            'quotations' => $this->getStatusCounts($this->quotations_table),
            'bookings'   => $this->getStatusCounts($this->bookings_table),
        ];
    }

    /**
     * Retrieve grouped record counts by status for a given business table.
     *
     * @return array<string, int>
     */
    public function getStatusCounts(string $table): array
    {
        if (!$this->isAllowedTable($table)) {
            return [];
        }

        $results = $this->wpdb->get_results(
            "SELECT status, COUNT(*) AS total
             FROM {$table}
             GROUP BY status",
            ARRAY_A
        );

        $counts = [];

        if (!is_array($results)) {
            return $counts;
        }

        foreach ($results as $result) {
            if (!isset($result['status'])) {
                continue;
            }
            $counts[(string) $result['status']] = (int) ($result['total'] ?? 0);
        }

        return $counts;
    }

    /**
     * Retrieve recent enquiries with customer info.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentEnquiries(int $limit = 5): array
    {
        $limit = max(1, min(50, $limit));

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT
                    e.id,
                    e.enquiry_type,
                    e.status,
                    e.created_at,
                    c.full_name,
                    c.email
                 FROM {$this->enquiries_table} e
                 LEFT JOIN {$this->customers_table} c
                    ON c.id = e.customer_id
                 ORDER BY e.created_at DESC
                 LIMIT %d",
                $limit
            ),
            ARRAY_A
        );

        return is_array($results) ? $results : [];
    }

    /**
     * Retrieve recent quotations with customer info.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentQuotations(int $limit = 5): array
    {
        $limit = max(1, min(50, $limit));

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT
                    q.id,
                    q.reference_number,
                    q.status,
                    q.updated_at,
                    c.full_name
                 FROM {$this->quotations_table} q
                 LEFT JOIN {$this->customers_table} c
                    ON c.id = q.customer_id
                 ORDER BY q.updated_at DESC
                 LIMIT %d",
                $limit
            ),
            ARRAY_A
        );

        return is_array($results) ? $results : [];
    }

    /**
     * Retrieve recent bookings with customer info.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getRecentBookings(int $limit = 5): array
    {
        $limit = max(1, min(50, $limit));

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT
                    b.id,
                    b.booking_reference,
                    b.travel_start_date,
                    b.travel_end_date,
                    b.status,
                    b.created_at,
                    c.full_name
                 FROM {$this->bookings_table} b
                 LEFT JOIN {$this->customers_table} c
                    ON c.id = b.customer_id
                 ORDER BY b.created_at DESC
                 LIMIT %d",
                $limit
            ),
            ARRAY_A
        );

        return is_array($results) ? $results : [];
    }

    private function countRecords(string $table, string $condition = ''): int
    {
        if (!$this->isAllowedTable($table)) {
            return 0;
        }

        $allowed_conditions = [
            '',
            "WHERE status <> 'closed'",
            "WHERE status = 'sent'",
            "WHERE status = 'draft'",
            "WHERE status = 'pending_confirmation'",
        ];

        $safe_condition = in_array($condition, $allowed_conditions, true) ? $condition : '';
        $query          = "SELECT COUNT(*) FROM {$table} {$safe_condition}";

        return (int) $this->wpdb->get_var($query);
    }

    private function isAllowedTable(string $table): bool
    {
        return in_array($table, [
            $this->customers_table,
            $this->enquiries_table,
            $this->quotations_table,
            $this->bookings_table,
        ], true);
    }
}