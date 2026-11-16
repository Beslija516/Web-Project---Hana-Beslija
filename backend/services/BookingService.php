<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/PricingListDao.php';
require_once __DIR__ . '/MailtrapService.php';

class BookingService extends BaseService
{
    private const STATUSES = ['pending', 'accepted', 'rejected'];

    private BookingDao $bookingDao;
    private UserDao $userDao;
    private PricingListDao $pricingListDao;
    private MailtrapService $mailtrapService;

    public function __construct()
    {
        $this->bookingDao = new BookingDao();
        parent::__construct($this->bookingDao);
        $this->userDao = new UserDao();
        $this->pricingListDao = new PricingListDao();
        $this->mailtrapService = new MailtrapService();
    }

    public function getAll(): array
    {
        return $this->bookingDao->getAllWithDetails();
    }

    public function getByStatus(string $status): array
    {
        $this->checkStatus($status);
        return $this->bookingDao->getByStatus($status);
    }

    public function getByUser(int $userId): array
    {
        return $this->bookingDao->getByUserId($userId);
    }

    public function create(array $data): array
    {
        $userId = (int) ($data['user_id'] ?? 0);
        $user = $this->userDao->getById($userId);
        if ($user === null) {
            throw new InvalidArgumentException('Korisnik ne postoji');
        }
        if ($user['status'] === 'banned') {
            throw new DomainException('Blokirani korisnik ne može slati zahtjeve');
        }

        $clean = $this->validate($data);
        $this->checkDayIsFree($clean['event_datetime'], null);

        $clean['user_id'] = $userId;
        $clean['status'] = 'pending';

        $booking = $this->dao->insert($clean);
        $booking['email_sent'] = $this->trySendEmail((int) $booking['id']);
        return $booking;
    }

    public function update(int $id, array $data): ?array
    {
        $booking = $this->getById($id);
        if ($booking === null) {
            return null;
        }
        if ($booking['status'] !== 'pending') {
            throw new DomainException('Samo zahtjev na čekanju se može mijenjati');
        }
        $clean = $this->validate($data);
        $this->checkDayIsFree($clean['event_datetime'], $id);
        $this->dao->update($id, $clean);
        return $this->dao->getById($id);
    }

    public function changeStatus(int $id, string $status): ?array
    {
        $booking = $this->getById($id);
        if ($booking === null) {
            return null;
        }
        $this->checkStatus($status);
        if ($status === 'accepted') {
            $this->checkDayIsFree($booking['event_datetime'], $id);
        }
        $this->dao->update($id, ['status' => $status]);
        $booking = $this->dao->getById($id);
        $booking['email_sent'] = $this->trySendEmail($id);
        return $booking;
    }

    public function sendStatusEmail(int $id): ?array
    {
        $booking = $this->getById($id);
        if ($booking === null) {
            return null;
        }
        $user = $this->userDao->getById((int) $booking['user_id']);
        if ($user === null) {
            throw new DomainException('Klijent ovog zahtjeva više ne postoji');
        }

        $date = new DateTime($booking['event_datetime']);
        $when = $date->format('d.m.Y.') . ' u ' . $date->format('H:i');
        [$subject, $message] = match ($booking['status']) {
            'accepted' => [
                'Vaš termin je potvrđen',
                "Emir je prihvatio vaš zahtjev za $when ({$booking['location']}). Vidimo se!",
            ],
            'rejected' => [
                'Vaš zahtjev nije prihvaćen',
                "Nažalost, Emir nije slobodan za $when. Pošaljite novi zahtjev za drugi datum.",
            ],
            default => [
                'Primili smo vaš zahtjev za termin',
                "Primili smo vaš zahtjev za $when ({$booking['location']}). Emir će vam se javiti uskoro.",
            ],
        };
        $text = "Zdravo {$user['name']},\n\n$message\n\nEmir Sijerčić Photography";

        $result = $this->mailtrapService->send($user['email'], $user['name'], $subject, $text);
        $result['booking_status'] = $booking['status'];
        return $result;
    }

    private function trySendEmail(int $id): bool
    {
        try {
            $this->sendStatusEmail($id);
            return true;
        } catch (ExternalServiceException $e) {
            return false;
        }
    }

    private function checkDayIsFree(string $datetime, ?int $bookingId): void
    {
        $day = substr($datetime, 0, 10);
        foreach ($this->bookingDao->getByStatus('accepted') as $accepted) {
            if ((int) $accepted['id'] !== $bookingId && substr($accepted['event_datetime'], 0, 10) === $day) {
                throw new DomainException('Emir je već zauzet tog dana');
            }
        }
    }

    private function checkStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status mora biti pending, accepted ili rejected');
        }
    }

    private function validate(array $data): array
    {
        $pricingId = $data['pricing_id'] ?? null;
        if ($pricingId === '' || $pricingId === null) {
            $pricingId = null;
        } else {
            $pricingId = (int) $pricingId;
            if ($this->pricingListDao->getById($pricingId) === null) {
                throw new InvalidArgumentException('Paket ne postoji');
            }
        }

        $location = trim($data['location'] ?? '');
        if ($location === '') {
            throw new InvalidArgumentException('Lokacija je obavezna');
        }
        if (mb_strlen($location) > 150) {
            throw new InvalidArgumentException('Lokacija je preduga (max 150 znakova)');
        }

        $raw = trim($data['event_datetime'] ?? '');
        $date = DateTime::createFromFormat('Y-m-d\TH:i', $raw) ?: DateTime::createFromFormat('Y-m-d H:i:s', $raw);
        if ($date === false) {
            throw new InvalidArgumentException('Datum i vrijeme nisu ispravni');
        }
        if ($date <= new DateTime()) {
            throw new InvalidArgumentException('Datum mora biti u budućnosti');
        }

        $budget = $data['budget'] ?? null;
        if ($budget === '' || $budget === null) {
            $budget = null;
        } elseif (!is_numeric($budget) || $budget < 0 || $budget > 999999.99) {
            throw new InvalidArgumentException('Budžet mora biti pozitivan broj');
        } else {
            $budget = round((float) $budget, 2);
        }

        return [
            'pricing_id'     => $pricingId,
            'location'       => $location,
            'event_datetime' => $date->format('Y-m-d H:i:s'),
            'budget'         => $budget,
            'requirements'   => trim($data['requirements'] ?? '') ?: null,
        ];
    }
}
