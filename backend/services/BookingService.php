<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/PricingListDao.php';
require_once __DIR__ . '/MailtrapService.php';

class BookingService extends BaseService
{
    private const STATUSES = ['pending', 'accepted', 'rejected'];

    protected string $notFoundMessage = 'Zahtjev nije pronađen';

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

    public function getAllFor(array $currentUser, ?string $status): array
    {
        if ($currentUser['role'] === Roles::CLIENT) {
            return $this->bookingDao->getByUserIdWithDetails((int) $currentUser['id']);
        }
        if ($status !== null) {
            $this->checkStatus($status);
            return $this->bookingDao->getByStatusWithDetails($status);
        }
        return $this->bookingDao->getAllWithDetails();
    }

    public function getByIdFor(int $id, array $currentUser): array
    {
        $booking = $this->getById($id);
        if ($currentUser['role'] === Roles::CLIENT) {
            $this->checkOwner($booking, $currentUser);
        }
        return $booking;
    }

    public function create(array $data, array $currentUser): array
    {
        $userId = (int) $currentUser['id'];
        $user = $this->userDao->getById($userId);
        if ($user === null || $user['status'] === 'banned') {
            throw new ForbiddenException('Blokirani korisnik ne može slati zahtjeve');
        }

        $clean = $this->validate($data);
        $this->checkDayIsFree($clean['event_datetime'], null);

        $clean['user_id'] = $userId;
        $clean['status'] = 'pending';

        $created = $this->dao->insert($clean);
        $booking = $this->getById($created['id']);
        $booking['email_sent'] = $this->trySendEmail((int) $booking['id']);
        return $booking;
    }

    public function update(int $id, array $data, array $currentUser): array
    {
        $booking = $this->getById($id);
        $this->checkOwner($booking, $currentUser);
        if ($booking['status'] !== 'pending') {
            throw new ValidationException('Samo zahtjev na čekanju se može mijenjati');
        }
        $clean = $this->validate($data);
        $this->checkDayIsFree($clean['event_datetime'], $id);
        $this->dao->update($id, $clean);
        return $this->getById($id);
    }

    public function deleteFor(int $id, array $currentUser): void
    {
        $booking = $this->getById($id);
        $this->checkOwner($booking, $currentUser);
        if ($currentUser['role'] !== Roles::ADMIN && $booking['status'] !== 'pending') {
            throw new ValidationException('Samo zahtjev na čekanju se može otkazati');
        }
        $this->dao->delete($id);
    }

    public function changeStatus(int $id, string $status): array
    {
        $booking = $this->getById($id);
        $this->checkStatus($status);
        if ($status === 'accepted') {
            $this->checkDayIsFree($booking['event_datetime'], $id);
        }
        $this->dao->update($id, ['status' => $status]);
        $booking = $this->getById($id);
        $booking['email_sent'] = $this->trySendEmail($id);
        return $booking;
    }

    public function sendStatusEmail(int $id): array
    {
        $booking = $this->getById($id);
        $user = $this->userDao->getById((int) $booking['user_id']);
        if ($user === null) {
            throw new ValidationException('Klijent ovog zahtjeva više ne postoji');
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
                throw new ValidationException('Emir je već zauzet tog dana');
            }
        }
    }

    private function checkStatus(string $status): void
    {
        if (!in_array($status, self::STATUSES, true)) {
            throw new ValidationException('Status mora biti pending, accepted ili rejected');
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
                throw new ValidationException('Paket ne postoji');
            }
        }

        $location = trim($data['location'] ?? '');
        if ($location === '') {
            throw new ValidationException('Lokacija je obavezna');
        }
        if (mb_strlen($location) > 150) {
            throw new ValidationException('Lokacija je preduga (max 150 znakova)');
        }

        $raw = trim($data['event_datetime'] ?? '');
        $date = DateTime::createFromFormat('Y-m-d\TH:i', $raw) ?: DateTime::createFromFormat('Y-m-d H:i:s', $raw);
        if ($date === false) {
            throw new ValidationException('Datum i vrijeme nisu ispravni');
        }
        if ($date <= new DateTime()) {
            throw new ValidationException('Datum mora biti u budućnosti');
        }

        $budget = $data['budget'] ?? null;
        if ($budget === '' || $budget === null) {
            $budget = null;
        } elseif (!is_numeric($budget) || $budget < 0 || $budget > 999999.99) {
            throw new ValidationException('Budžet mora biti pozitivan broj');
        } else {
            $budget = round((float) $budget, 2);
        }

        $requirements = trim($data['requirements'] ?? '');
        if (mb_strlen($requirements) > 2000) {
            throw new ValidationException('Opis je predug (max 2000 znakova)');
        }

        return [
            'pricing_id'     => $pricingId,
            'location'       => $location,
            'event_datetime' => $date->format('Y-m-d H:i:s'),
            'budget'         => $budget,
            'requirements'   => $requirements ?: null,
        ];
    }
}
