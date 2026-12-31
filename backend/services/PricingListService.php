<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PricingListDao.php';

class PricingListService extends BaseService
{
    protected string $notFoundMessage = 'Paket nije pronađen';

    private PricingListDao $pricingListDao;

    public function __construct()
    {
        $this->pricingListDao = new PricingListDao();
        parent::__construct($this->pricingListDao);
    }

    public function getAll(): array
    {
        return $this->pricingListDao->getAllByPrice();
    }

    public function create(array $data): array
    {
        $created = $this->dao->insert($this->validate($data));
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data): array
    {
        $this->getById($id);
        $this->dao->update($id, $this->validate($data));
        return $this->getById($id);
    }

    private function validate(array $data): array
    {
        Validator::required($data, ['service_name' => 'Naziv usluge', 'price' => 'Cijena', 'duration_hours' => 'Trajanje']);
        return [
            'service_name'      => Validator::text($data['service_name'], 'Naziv usluge', 2, 100),
            'price'             => Validator::money($data['price'], 'Cijena', 0.01, 999999.99),
            'duration_hours'    => Validator::integer($data['duration_hours'], 'Trajanje', 1, 12),
            'description'       => Validator::optionalText($data['description'] ?? null, 'Opis', 1000),
            'included_features' => Validator::optionalText($data['included_features'] ?? null, 'Uključeno', 1000),
        ];
    }
}
