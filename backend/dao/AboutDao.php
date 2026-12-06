<?php
require_once __DIR__ . '/BaseDao.php';

class AboutDao extends BaseDao
{
    public function __construct()
    {
        parent::__construct('about', ['bio', 'years_experience', 'events_count', 'clients_count', 'photo_path']);
    }
}
