<?php
require_once __DIR__ . '/BaseDao.php';

class PricingListDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('pricing_list');
    }

    public function getAllByPrice(): array
    {
        $stmt = $this->connection->query('SELECT * FROM pricing_list ORDER BY price');
        return $stmt->fetchAll();
    }
}
