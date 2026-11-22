<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';

class UserService extends BaseService
{
    private const STATUSES = ['active', 'banned'];
    private const CHANGEABLE_ROLES = [Roles::CLIENT, Roles::PHOTOGRAPHER];
    private const PASSWORD_MIN = 8;

    protected string $notFoundMessage = 'Korisnik nije pronađen';

    private UserDao $userDao;

    public function __construct()
    {
        $this->userDao = new UserDao();
        parent::__construct($this->userDao);
    }

    public function getAllFor(array $currentUser, ?string $role): array
    {
        if ($currentUser['role'] === Roles::PHOTOGRAPHER) {
            $role = Roles::CLIENT;
        }
        if ($role !== null && !in_array($role, Roles::all(), true)) {
            throw new ValidationException('Uloga mora biti client, photographer ili admin');
        }
        $users = $role !== null ? $this->userDao->getByRole($role) : $this->dao->getAll();
        return array_map(fn(array $u): array => $this->hidePassword($u), $users);
    }

    public function getById(int $id): array
    {
        return $this->hidePassword(parent::getById($id));
    }

    public function getByIdFor(int $id, array $currentUser): array
    {
        $user = $this->getById($id);
        $this->checkCanView($user, $currentUser);
        return $user;
    }

    public function create(array $data): array
    {
        $clean = $this->validate($data, null);
        $this->validatePassword($data['password'] ?? '');

        $clean['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $clean['role'] = Roles::CLIENT;
        $clean['status'] = 'active';

        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function update(int $id, array $data, array $currentUser): array
    {
        $this->getById($id);
        $this->checkSelfOrAdmin($id, $currentUser);
        $this->dao->update($id, $this->validate($data, $id));
        return $this->getById($id);
    }

    public function changePassword(int $id, array $data): void
    {
        $user = $this->userDao->getById($id);
        if ($user === null) {
            throw new NotFoundException($this->notFoundMessage);
        }
        if (!password_verify((string) ($data['current_password'] ?? ''), $user['password_hash'])) {
            throw new ValidationException('Trenutna lozinka nije tačna');
        }
        $this->validatePassword($data['password'] ?? '');
        if (($data['password_repeat'] ?? null) !== $data['password']) {
            throw new ValidationException('Lozinke se ne poklapaju');
        }
        $this->dao->update($id, ['password_hash' => password_hash($data['password'], PASSWORD_DEFAULT)]);
    }

    public function changeStatus(int $id, string $status, array $currentUser): array
    {
        $user = $this->getById($id);
        if (!in_array($status, self::STATUSES, true)) {
            throw new ValidationException('Status mora biti active ili banned');
        }
        if ($user['role'] === Roles::ADMIN) {
            throw new ValidationException('Admin se ne može blokirati');
        }
        if ($currentUser['role'] === Roles::PHOTOGRAPHER && $user['role'] !== Roles::CLIENT) {
            throw new ForbiddenException('Fotograf može blokirati samo klijente');
        }
        $this->dao->update($id, ['status' => $status]);
        return $this->getById($id);
    }

    public function changeRole(int $id, string $role): array
    {
        $user = $this->getById($id);
        if (!in_array($role, self::CHANGEABLE_ROLES, true)) {
            throw new ValidationException('Uloga može biti samo client ili photographer');
        }
        if ($user['role'] === Roles::ADMIN) {
            throw new ValidationException('Ulogu admina nije moguće promijeniti');
        }
        $this->dao->update($id, ['role' => $role]);
        return $this->getById($id);
    }

    public function deleteFor(int $id, array $currentUser): void
    {
        $user = $this->getById($id);
        $this->checkSelfOrAdmin($id, $currentUser);
        if ($user['role'] === Roles::ADMIN) {
            throw new ValidationException('Admin se ne može obrisati');
        }
        $this->dao->delete($id);
    }

    private function checkSelfOrAdmin(int $id, array $currentUser): void
    {
        if ($currentUser['role'] !== Roles::ADMIN && (int) $currentUser['id'] !== $id) {
            throw new ForbiddenException('Možete mijenjati samo svoj profil');
        }
    }

    private function checkCanView(array $user, array $currentUser): void
    {
        $isSelf = (int) $currentUser['id'] === (int) $user['id'];
        $isAdmin = $currentUser['role'] === Roles::ADMIN;
        $photographerViewsClient = $currentUser['role'] === Roles::PHOTOGRAPHER && $user['role'] === Roles::CLIENT;
        if (!$isSelf && !$isAdmin && !$photographerViewsClient) {
            throw new ForbiddenException('Nemate dozvolu da vidite ovog korisnika');
        }
    }

    private function hidePassword(array $user): array
    {
        unset($user['password_hash']);
        return $user;
    }

    private function validatePassword(mixed $password): void
    {
        if (!is_string($password) || mb_strlen($password) < self::PASSWORD_MIN) {
            throw new ValidationException('Lozinka mora imati najmanje ' . self::PASSWORD_MIN . ' znakova');
        }
    }

    private function validate(array $data, ?int $id): array
    {
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            throw new ValidationException('Ime i prezime je obavezno');
        }
        if (mb_strlen($name) > 100) {
            throw new ValidationException('Ime je predugo (max 100 znakova)');
        }

        $email = strtolower(trim($data['email'] ?? ''));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 150) {
            throw new ValidationException('Email nije ispravan');
        }
        $existing = $this->userDao->getByEmail($email);
        if ($existing !== null && (int) $existing['id'] !== $id) {
            throw new ValidationException('Račun s ovim emailom već postoji');
        }

        $phone = trim($data['phone'] ?? '');
        if ($phone !== '' && !preg_match('/^[0-9 +\/-]{6,30}$/', $phone)) {
            throw new ValidationException('Broj telefona nije ispravan');
        }

        return [
            'name'  => $name,
            'email' => $email,
            'phone' => $phone ?: null,
        ];
    }
}
