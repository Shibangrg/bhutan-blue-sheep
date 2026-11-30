<?php

namespace BlueSheep\BusinessManager\Modules\Notifications;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles database persistence and concurrency-safe locking for notification logs.
 */
final class NotificationRepository
{
    /**
     * WordPress database instance.
     *
     * @var \wpdb
     */
    private \wpdb $wpdb;

    /**
     * Prefixed notification log table name.
     */
    private string $table;

    /**
     * Initialize the notification repository.
     */
    public function __construct()
    {
        global $wpdb;

        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'bs_notification_log';
    }

    /**
     * Create a notification log record or return the existing ID for the same event/entity.
     *
     * Relies on the uq_notification_event_entity unique index from Migration 3
     * to prevent duplicate rows under concurrent requests.
     *
     * @param string $event_type          Notification event identifier.
     * @param string $related_entity_type Related entity type (e.g., enquiry).
     * @param int    $related_entity_id   Related entity ID.
     * @param string $recipient           Recipient reference (e.g., email address).
     *
     * @return int|false Notification ID on success, false on failure.
     */
    public function create(
        string $event_type,
        string $related_entity_type,
        int $related_entity_id,
        string $recipient
    ): int|false {
        $event_type = sanitize_key($event_type);
        $related_entity_type = sanitize_key($related_entity_type);
        $recipient = sanitize_text_field($recipient);

        if (
            $event_type === ''
            || $related_entity_type === ''
            || $related_entity_id <= 0
            || $recipient === ''
        ) {
            return false;
        }

        $now = current_time('mysql', true);

        $sql = $this->wpdb->prepare(
            "INSERT IGNORE INTO {$this->table} (
                event_type,
                related_entity_type,
                related_entity_id,
                recipient_reference,
                delivery_status,
                provider_reference,
                attempt_count,
                last_attempt_at,
                created_at
            ) VALUES (%s, %s, %d, %s, %s, NULL, %d, NULL, %s)",
            $event_type,
            $related_entity_type,
            $related_entity_id,
            $recipient,
            'pending',
            0,
            $now
        );

        $result = $this->wpdb->query($sql);

        if ($result === false) {
            return false;
        }

        $insert_id = (int) $this->wpdb->insert_id;

        if ($insert_id > 0) {
            return $insert_id;
        }

        $existing = $this->getByEventAndEntity(
            $event_type,
            $related_entity_type,
            $related_entity_id
        );

        if ($existing === null || !isset($existing['id'])) {
            return false;
        }

        return (int) $existing['id'];
    }

    /**
     * Atomically claim a notification record for delivery.
     *
     * Transitions status from pending or failed to sending and increments attempt_count.
     * Only the single caller that updates the row is permitted to invoke wp_mail().
     *
     * @param int $notification_id Notification ID.
     *
     * @return bool True if this process claimed delivery, false if already sent or in progress.
     */
    public function claimForDelivery(int $notification_id): bool
    {
        if ($notification_id <= 0) {
            return false;
        }

        $now = current_time('mysql', true);

        $sql = $this->wpdb->prepare(
            "UPDATE {$this->table}
             SET delivery_status = %s,
                 attempt_count = attempt_count + 1,
                 last_attempt_at = %s
             WHERE id = %d
               AND delivery_status IN ('pending', 'failed')",
            'sending',
            $now,
            $notification_id
        );

        $updated = $this->wpdb->query($sql);

        return $updated === 1;
    }

    /**
     * Finalize the delivery status of a claimed notification attempt.
     *
     * @param int         $notification_id    Notification ID.
     * @param string      $delivery_status    Final status ('sent' or 'failed').
     * @param string|null $provider_reference Optional mail provider reference.
     *
     * @return bool
     */
    public function finalizeAttempt(
        int $notification_id,
        string $delivery_status,
        ?string $provider_reference = null
    ): bool {
        if ($notification_id <= 0) {
            return false;
        }

        if (!in_array($delivery_status, ['sent', 'failed'], true)) {
            return false;
        }

        $now = current_time('mysql', true);

        if ($provider_reference !== null) {
            $provider_reference = sanitize_text_field($provider_reference);

            $sql = $this->wpdb->prepare(
                "UPDATE {$this->table}
                 SET delivery_status = %s,
                     provider_reference = %s,
                     last_attempt_at = %s
                 WHERE id = %d",
                $delivery_status,
                $provider_reference,
                $now,
                $notification_id
            );
        } else {
            $sql = $this->wpdb->prepare(
                "UPDATE {$this->table}
                 SET delivery_status = %s,
                     last_attempt_at = %s
                 WHERE id = %d",
                $delivery_status,
                $now,
                $notification_id
            );
        }

        $updated = $this->wpdb->query($sql);

        return $updated !== false;
    }

    /**
     * Record a delivery attempt directly (retained for backward compatibility).
     *
     * @param int         $notification_id    Notification ID.
     * @param string      $delivery_status    Delivery status ('sent' or 'failed').
     * @param string|null $provider_reference Optional provider reference.
     *
     * @return bool
     */
    public function recordAttempt(
        int $notification_id,
        string $delivery_status,
        ?string $provider_reference = null
    ): bool {
        if ($notification_id <= 0) {
            return false;
        }

        if (!in_array($delivery_status, ['sent', 'failed'], true)) {
            return false;
        }

        $now = current_time('mysql', true);

        if ($provider_reference !== null) {
            $provider_reference = sanitize_text_field($provider_reference);

            $sql = $this->wpdb->prepare(
                "UPDATE {$this->table}
                 SET delivery_status = %s,
                     provider_reference = %s,
                     attempt_count = attempt_count + 1,
                     last_attempt_at = %s
                 WHERE id = %d",
                $delivery_status,
                $provider_reference,
                $now,
                $notification_id
            );
        } else {
            $sql = $this->wpdb->prepare(
                "UPDATE {$this->table}
                 SET delivery_status = %s,
                     attempt_count = attempt_count + 1,
                     last_attempt_at = %s
                 WHERE id = %d",
                $delivery_status,
                $now,
                $notification_id
            );
        }

        $updated = $this->wpdb->query($sql);

        return $updated !== false;
    }

    /**
     * Retrieve a notification record by ID.
     *
     * @param int $notification_id Notification ID.
     *
     * @return array<string, mixed>|null
     */
    public function getById(int $notification_id): ?array
    {
        if ($notification_id <= 0) {
            return null;
        }

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE id = %d",
                $notification_id
            ),
            ARRAY_A
        );

        return is_array($row) ? $row : null;
    }

    /**
     * Retrieve a notification record by its unique event and entity combination.
     *
     * @param string $event_type          Notification event identifier.
     * @param string $related_entity_type Related entity type.
     * @param int    $related_entity_id   Related entity ID.
     *
     * @return array<string, mixed>|null
     */
    public function getByEventAndEntity(
        string $event_type,
        string $related_entity_type,
        int $related_entity_id
    ): ?array {
        $event_type = sanitize_key($event_type);
        $related_entity_type = sanitize_key($related_entity_type);

        if (
            $event_type === ''
            || $related_entity_type === ''
            || $related_entity_id <= 0
        ) {
            return null;
        }

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare(
                "SELECT *
                 FROM {$this->table}
                 WHERE event_type = %s
                   AND related_entity_type = %s
                   AND related_entity_id = %d
                 LIMIT 1",
                $event_type,
                $related_entity_type,
                $related_entity_id
            ),
            ARRAY_A
        );

        return is_array($row) ? $row : null;
    }

    /**
     * Retrieve notification history for a specific entity.
     *
     * @param string $entity_type Related entity type.
     * @param int    $entity_id   Related entity ID.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getByEntity(
        string $entity_type,
        int $entity_id
    ): array {
        $entity_type = sanitize_key($entity_type);

        if ($entity_type === '' || $entity_id <= 0) {
            return [];
        }

        $results = $this->wpdb->get_results(
            $this->wpdb->prepare(
                "SELECT *
                 FROM {$this->table}
                 WHERE related_entity_type = %s
                   AND related_entity_id = %d
                 ORDER BY created_at DESC, id DESC",
                $entity_type,
                $entity_id
            ),
            ARRAY_A
        );

        return is_array($results) ? $results : [];
    }
}