<?php
require_once __DIR__ . '/BaseDao.php';

class BookingDao extends BaseDao
{
    private const DETAILS_SQL = 'SELECT b.*, u.name AS client_name, u.email AS client_email,
                u.phone AS client_phone, pl.service_name
         FROM bookings b
         INNER JOIN users u ON b.user_id = u.id
         LEFT JOIN pricing_list pl ON b.pricing_id = pl.id';

    public function __construct()
    {
        parent::__construct('bookings', ['user_id', 'pricing_id', 'location', 'event_datetime', 'duration_hours', 'budget', 'requirements', 'status']);
    }

    public function getAllWithDetails(): array
    {
        return $this->query(self::DETAILS_SQL . ' ORDER BY b.event_datetime');
    }

    public function getByIdWithDetails(int $id): ?array
    {
        return $this->queryUnique(self::DETAILS_SQL . ' WHERE b.id = :id', ['id' => $id]);
    }

    public function getByStatusWithDetails(string $status): array
    {
        return $this->query(self::DETAILS_SQL . ' WHERE b.status = :status ORDER BY b.event_datetime', ['status' => $status]);
    }

    public function getByUserIdWithDetails(int $userId): array
    {
        return $this->query(self::DETAILS_SQL . ' WHERE b.user_id = :user_id ORDER BY b.event_datetime', ['user_id' => $userId]);
    }

    public function countPendingByUserId(int $userId, string $now): int
    {
        return (int) $this->queryUnique(
            "SELECT COUNT(*) AS total FROM bookings WHERE user_id = :user_id AND status = 'pending' AND event_datetime > :now",
            ['user_id' => $userId, 'now' => $now]
        )['total'];
    }

    // Accepted bookings that overlap with $from - $to, every booking also takes $breakMinutes after it ends
    public function getAcceptedBetween(string $from, string $to, int $breakMinutes): array
    {
        return $this->query(
            "SELECT * FROM bookings WHERE status = 'accepted' AND event_datetime < :to_time
             AND DATE_ADD(event_datetime, INTERVAL duration_hours * 60 + :break_minutes MINUTE) > :from_time",
            ['from_time' => $from, 'to_time' => $to, 'break_minutes' => $breakMinutes]
        );
    }
}
