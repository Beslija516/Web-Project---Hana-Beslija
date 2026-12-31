<?php
require_once __DIR__ . '/BaseDao.php';

class PricingListDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('pricing_list', ['service_name', 'price', 'duration_hours', 'description', 'included_features']);
    }

    public function getAllByPrice(): array
    {
        return $this->query('SELECT * FROM pricing_list ORDER BY price, id');
    }
}
