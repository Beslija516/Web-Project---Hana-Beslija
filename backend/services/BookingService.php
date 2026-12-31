<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/BookingDao.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/PricingListDao.php';
require_once __DIR__ . '/MailtrapService.php';
require_once __DIR__ . '/LimitService.php';
require_once __DIR__ . '/../utils/EmailTemplate.php';

class BookingService extends BaseService
{
    private const STATUSES = ['pending', 'accepted', 'rejected'];
    private const MAX_PENDING = 3;
    private const MAX_PER_DAY = 5;
    private const FIRST_HOUR = 8;
    private const BREAK_MINUTES = 30;
    private const MAX_MESSAGE = 2000;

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
        $booking['email_sent'] = $this->trySendEmail($booking);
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
        $booking['email_sent'] = $this->trySendEmail($booking);
        return $booking;
    }

    public function sendMessage(int $id, mixed $message): array
    {
        $booking = $this->getById($id);
        $message = Validator::text($message, 'Poruka', 2, self::MAX_MESSAGE);
        return $this->sendToClient($booking, 'Poruka o vašem terminu ' . $this->formatDate($booking), $message);
    }

    private function sendStatusEmail(array $booking): array
    {
        $date = $this->formatDate($booking);
        [$subject, $message] = match ($booking['status']) {
            'accepted' => ["Vaš termin je prihvaćen: $date", 'Vaš termin je prihvaćen. Vidimo se!'],
            'rejected' => ["Vaš zahtjev nije prihvaćen: $date", 'Nažalost, traženi termin nije slobodan. Možete poslati novi zahtjev za drugi datum.'],
            default    => ["Zahtjev za termin je primljen: $date", 'Vaš zahtjev za termin je primljen.'],
        };
        return $this->sendToClient($booking, $subject, $message);
    }

    private function sendToClient(array $booking, string $subject, string $message): array
    {
        $user = $this->userDao->getById((int) $booking['user_id']);
        if ($user === null) {
            throw new ValidationException('Klijent ovog zahtjeva više ne postoji');
        }

        $details = [
            'Termin'   => $this->formatDate($booking),
            'Trajanje' => $booking['duration_hours'] . ' h',
            'Lokacija' => $booking['location'],
        ];
        if ($booking['service_name'] !== null) {
            $details['Paket'] = $booking['service_name'];
        }
        $note = EmailTemplate::contactLine();
        $text = EmailTemplate::text($user['name'], $message, $details, $note);
        $html = EmailTemplate::html($user['name'], $message, $details, $note);

        $result = $this->mailtrapService->send($user['email'], $user['name'], $subject, $text, 'Booking', $html);
        $result['booking_status'] = $booking['status'];
        return $result;
    }

    private function formatDate(array $booking): string
    {
        $date = new DateTime($booking['event_datetime']);
        return $date->format('d.m.Y.') . ' u ' . $date->format('H:i');
    }

    private function trySendEmail(array $booking): bool
    {
        try {
            $this->sendStatusEmail($booking);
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
            . "\n\nZahtjev možeš prihvatiti ili odbiti u kontrolnoj ploči.";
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
            throw new TooManyRequestsException('Već imaš ' . self::MAX_PENDING . ' zahtjeva na čekanju. Sačekaj odgovor ili otkaži jedan zahtjev.');
        }
        // Counts cancelled requests too, because every new request sends emails
        $this->limitService->start('booking', "user $userId", self::MAX_PER_DAY, 24 * 60,
            'Možeš poslati najviše ' . self::MAX_PER_DAY . ' zahtjeva u 24 sata. Pokušaj ponovo sutra.');
    }

    private function checkTimeIsFree(string $datetime, int $hours, ?int $bookingId): void
    {
        $minutes = $hours * 60 + self::BREAK_MINUTES;
        $end = (new DateTime($datetime))->modify("+$minutes minutes")->format('Y-m-d H:i:s');
        foreach ($this->bookingDao->getAcceptedBetween($datetime, $end, self::BREAK_MINUTES) as $accepted) {
            if ((int) $accepted['id'] !== $bookingId) {
                $from = new DateTime($accepted['event_datetime']);
                $to = (clone $from)->modify("+{$accepted['duration_hours']} hours");
                throw new ValidationException('Termin je već zauzet: ' . $from->format('d.m.Y.') . ' od ' . $from->format('H:i') . ' do ' . $to->format('H:i')
                    . '. Između termina treba ' . self::BREAK_MINUTES . ' minuta pauze, pa izaberi drugo vrijeme ili datum.');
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
