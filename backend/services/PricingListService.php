<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/PricingListDao.php';

class PricingListService extends BaseService
{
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
        return $this->dao->insert($this->validate($data));
    }

    public function update(int $id, array $data): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $this->dao->update($id, $this->validate($data));
        return $this->dao->getById($id);
    }

    private function validate(array $data): array
    {
        $name = trim($data['service_name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Naziv usluge je obavezan');
        }
        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('Naziv usluge je predug (max 100 znakova)');
        }

        $price = $data['price'] ?? null;
        if (!is_numeric($price) || $price <= 0 || $price > 999999.99) {
            throw new InvalidArgumentException('Cijena mora biti broj veći od 0');
        }

        return [
            'service_name'      => $name,
            'price'             => round((float) $price, 2),
            'description'       => trim($data['description'] ?? '') ?: null,
            'included_features' => trim($data['included_features'] ?? '') ?: null,
        ];
    }
}
