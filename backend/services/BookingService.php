<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/PricingListDao.php';
require_once __DIR__ . '/MailtrapService.php';
require_once __DIR__ . '/LimitService.php';

class BookingService extends BaseService
{
    private const STATUSES = ['pending', 'accepted', 'rejected'];
    private const MAX_PENDING = 3;
    private const MAX_PER_DAY = 5;

    protected string $notFoundMessage = 'Zahtjev nije pronađen';

    private BookingDao $bookingDao;
    private UserDao $userDao;
    private PricingListDao $pricingListDao;
    private MailtrapService $mailtrapService;
    private LimitService $limitService;

    public function __construct()
    {
        $this->bookingDao = new BookingDao();
        parent::__construct($this->bookingDao);
        $this->userDao = new UserDao();
        $this->pricingListDao = new PricingListDao();
        $this->mailtrapService = new MailtrapService();
        $this->limitService = new LimitService();
    }

    public function getById(int $id): array
    {
        $booking = $id > 0 ? $this->bookingDao->getByIdWithDetails($id) : null;
        if ($booking === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        return $booking;
    }

    public function getAllFor(array $currentUser, mixed $status): array
    {
        if ($currentUser['role'] === Roles::CLIENT) {
            return $this->bookingDao->getByUserIdWithDetails((int) $currentUser['id']);
        }
        if ($status !== null && $status !== '') {
            return $this->bookingDao->getByStatusWithDetails(Validator::oneOf($status, 'Status', self::STATUSES));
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
        $clean = $this->validate($data);
        $this->checkDayIsFree($clean['event_datetime'], null);
        if ($currentUser['role'] === Roles::CLIENT) {
            $this->checkLimits((int) $currentUser['id']);
        }

        $clean['user_id'] = (int) $currentUser['id'];
        $clean['status'] = 'pending';

        $created = $this->dao->insert($clean);
        $booking = $this->getById($created['id']);
        $booking['email_sent'] = $this->trySendEmail((int) $booking['id']);
        $this->notifyPhotographers($booking);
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

    public function changeStatus(int $id, mixed $status): array
    {
        $booking = $this->getById($id);
        $status = Validator::oneOf($status, 'Status', self::STATUSES);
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

        $result = $this->mailtrapService->send($user['email'], $user['name'], $subject, $text, 'Booking');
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

    private function notifyPhotographers(array $booking): void
    {
        $date = new DateTime($booking['event_datetime']);
        $text = "Novi zahtjev za termin:\n\nKlijent: {$booking['client_name']} ({$booking['client_email']}, " . ($booking['client_phone'] ?? '-') . ")\n"
            . 'Datum: ' . $date->format('d.m.Y. H:i') . "\nLokacija: {$booking['location']}\nPaket: " . ($booking['service_name'] ?? 'nije izabran')
            . "\n\nZahtjev možete prihvatiti ili odbiti u kontrolnoj ploči.";
        foreach ($this->userDao->getByRole(Roles::PHOTOGRAPHER) as $photographer) {
            if ($photographer['status'] !== 'active') {
                continue;
            }
            try {
                $this->mailtrapService->send($photographer['email'], $photographer['name'], 'Novi zahtjev za termin', $text, 'New booking');
            } catch (ExternalServiceException $e) {
            }
        }
    }

    private function checkLimits(int $userId): void
    {
        if ($this->bookingDao->countPendingByUserId($userId, date('Y-m-d H:i:s')) >= self::MAX_PENDING) {
            throw new TooManyRequestsException('Već imate ' . self::MAX_PENDING . ' zahtjeva na čekanju. Sačekajte Emirov odgovor ili otkažite jedan zahtjev.');
        }
        // Counts cancelled requests too, because every new request sends emails
        $this->limitService->start('booking', "user $userId", self::MAX_PER_DAY, 24 * 60,
            'Možete poslati najviše ' . self::MAX_PER_DAY . ' zahtjeva u 24 sata. Pokušajte ponovo sutra.');
    }

    private function checkDayIsFree(string $datetime, ?int $bookingId): void
    {
        $day = substr($datetime, 0, 10);
        $nextDay = date('Y-m-d', strtotime($day . ' +1 day'));
        foreach ($this->bookingDao->getAcceptedOnDay($day . ' 00:00:00', $nextDay . ' 00:00:00') as $accepted) {
            if ((int) $accepted['id'] !== $bookingId) {
                throw new ValidationException('Emir je već zauzet tog dana');
            }
        }
    }

    private function validate(array $data): array
    {
        $pricingId = $data['pricing_id'] ?? null;
        if ($pricingId === '' || $pricingId === null) {
            $pricingId = null;
        } else {
            $pricingId = Validator::integer($pricingId, 'Paket', 1, PHP_INT_MAX);
            if ($this->pricingListDao->getById($pricingId) === null) {
                throw new ValidationException('Paket ne postoji');
            }
        }

        Validator::required($data, ['location' => 'Lokacija', 'event_datetime' => 'Datum i vrijeme']);

        $budget = $data['budget'] ?? null;
        $budget = ($budget === '' || $budget === null) ? null : Validator::money($budget, 'Budžet', 0, 999999.99);

        return [
            'pricing_id'     => $pricingId,
            'location'       => Validator::text($data['location'], 'Lokacija', 2, 150),
            'event_datetime' => Validator::futureDatetime($data['event_datetime'], 'Datum i vrijeme'),
            'budget'         => $budget,
            'requirements'   => Validator::optionalText($data['requirements'] ?? null, 'Opis', 2000),
        ];
    }
}
