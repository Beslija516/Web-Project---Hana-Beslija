<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/AboutDao.php';
require_once __DIR__ . '/../utils/ImageUpload.php';

class AboutService extends BaseService
{
    private const ABOUT_ID = 1;

    protected string $notFoundMessage = 'Stranica O Emiru nije pronađena';

    public function __construct()
    {
        parent::__construct(new AboutDao());
    }

    public function get(): array
    {
        return $this->getById(self::ABOUT_ID);
    }

    public function update(array $data): array
    {
        $this->get();
        $this->dao->update(self::ABOUT_ID, [
            'bio'              => Validator::optionalText($data['bio'] ?? null, 'Biografija', 5000),
            'years_experience' => Validator::integer($data['years_experience'] ?? 0, 'Godine iskustva', 0, 100),
            'events_count'     => Validator::integer($data['events_count'] ?? 0, 'Broj događaja', 0, 1000000),
            'clients_count'    => Validator::integer($data['clients_count'] ?? 0, 'Broj klijenata', 0, 1000000),
        ]);
        return $this->get();
    }

    public function uploadPhoto(mixed $file): array
    {
        $about = $this->get();
        $path = ImageUpload::store($file);
        $this->dao->update(self::ABOUT_ID, ['photo_path' => $path]);
        ImageUpload::remove($about['photo_path']);
        return $this->get();
    }
}
