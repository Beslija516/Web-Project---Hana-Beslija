<?php
require_once __DIR__ . '/BaseDao.php';

class BookingDao extends BaseDao
{
    private const DETAILS_SQL =
    'SELECT b.*, u.name AS client_name, u.email AS client_email,
                u.phone AS client_phone, pl.service_name
         FROM bookings b
         INNER JOIN users u ON b.user_id = u.id
         LEFT JOIN pricing_list pl ON b.pricing_id = pl.id';

    public function __construct()
    {
        parent::__construct('bookings');
    }

    public function getAllWithDetails(): array
    {
        $stmt = $this->connection->query(self::DETAILS_SQL . ' ORDER BY b.event_datetime');
        return $stmt->fetchAll();
    }

    public function getByStatusWithDetails(string $status): array
    {
        $stmt = $this->connection->prepare(
            self::DETAILS_SQL . ' WHERE b.status = :status ORDER BY b.event_datetime'
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }

    public function getByUserIdWithDetails(int $userId): array
    {
        $stmt = $this->connection->prepare(
            self::DETAILS_SQL . ' WHERE b.user_id = :user_id ORDER BY b.event_datetime'
        );
        $stmt->execute(['user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getByStatus(string $status): array
    {
        $stmt = $this->connection->prepare(
            'SELECT * FROM bookings WHERE status = :status ORDER BY event_datetime'
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }
}
