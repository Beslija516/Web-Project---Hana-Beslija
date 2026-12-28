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
    private const FIRST_HOUR = 8;
    // Time Emir needs between two bookings
    private const BREAK_MINUTES = 30;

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
        $this->checkTimeIsFree($clean['event_datetime'], $clean['duration_hours'], null);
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
        $this->checkTimeIsFree($clean['event_datetime'], $clean['duration_hours'], $id);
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
            $this->checkTimeIsFree($booking['event_datetime'], (int) $booking['duration_hours'], $id);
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
            . 'Datum: ' . $date->format('d.m.Y. H:i') . "\nTrajanje: {$booking['duration_hours']} h\nLokacija: {$booking['location']}\nPaket: " . ($booking['service_name'] ?? 'nije izabran')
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

    private function checkTimeIsFree(string $datetime, int $hours, ?int $bookingId): void
    {
        $minutes = $hours * 60 + self::BREAK_MINUTES;
        $end = (new DateTime($datetime))->modify("+$minutes minutes")->format('Y-m-d H:i:s');
        foreach ($this->bookingDao->getAcceptedBetween($datetime, $end, self::BREAK_MINUTES) as $accepted) {
            if ((int) $accepted['id'] !== $bookingId) {
                $from = new DateTime($accepted['event_datetime']);
                $to = (clone $from)->modify("+{$accepted['duration_hours']} hours");
                throw new ValidationException('Emir je već zauzet ' . $from->format('d.m.Y.') . ' od ' . $from->format('H:i') . ' do ' . $to->format('H:i')
                    . '. Između termina mu treba ' . self::BREAK_MINUTES . ' minuta, pa izaberite drugo vrijeme ili datum.');
            }
        }
    }

    private function validate(array $data): array
    {
        $pricingId = $data['pricing_id'] ?? null;
        if ($pricingId === '' || $pricingId === null) {
            $pricingId = null;
            $hours = Validator::integer($data['duration_hours'] ?? null, 'Trajanje', 1, 12);
        } else {
            $pricingId = Validator::integer($pricingId, 'Paket', 1, PHP_INT_MAX);
            $package = $this->pricingListDao->getById($pricingId);
            if ($package === null) {
                throw new ValidationException('Paket ne postoji');
            }
            // A package has its own duration, whatever the client sends
            $hours = (int) $package['duration_hours'];
        }

        Validator::required($data, ['location' => 'Lokacija', 'event_datetime' => 'Datum i vrijeme']);

        $budget = $data['budget'] ?? null;
        $budget = ($budget === '' || $budget === null) ? null : Validator::money($budget, 'Budžet', 0, 999999.99);

        $eventDatetime = Validator::futureDatetime($data['event_datetime'], 'Datum i vrijeme');
        if ((int) substr($eventDatetime, 11, 2) < self::FIRST_HOUR) {
            throw new ValidationException('Termini su mogući od 08:00 do 23:30');
        }

        return [
            'pricing_id'     => $pricingId,
            'location'       => Validator::text($data['location'], 'Lokacija', 2, 150),
            'event_datetime' => $eventDatetime,
            'duration_hours' => $hours,
            'budget'         => $budget,
            'requirements'   => Validator::optionalText($data['requirements'] ?? null, 'Opis', 2000),
        ];
    }
}
