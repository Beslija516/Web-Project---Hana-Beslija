<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../utils/ImageUpload.php';

class UserService extends BaseService
{
    private const STATUSES = ['active', 'banned'];
    private const CHANGEABLE_ROLES = [Roles::CLIENT, Roles::PHOTOGRAPHER];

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
        if ($role !== null) {
            Validator::oneOf($role, 'Uloga', Roles::all());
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
        $clean['password_hash'] = password_hash(Validator::password($data['password'] ?? null), PASSWORD_DEFAULT);
        $clean['role'] = Roles::CLIENT;
        $clean['status'] = 'active';

        $created = $this->dao->insert($clean);
        return $this->getById($created['id']);
    }

    public function createByAdmin(array $data): array
    {
        $clean = $this->validate($data, null);
        $clean['password_hash'] = password_hash(Validator::password($data['password'] ?? null), PASSWORD_DEFAULT);
        $clean['role'] = Validator::oneOf($data['role'] ?? Roles::CLIENT, 'Uloga', self::CHANGEABLE_ROLES);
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
        $user = parent::getById($id);
        if (!password_verify((string) ($data['current_password'] ?? ''), $user['password_hash'])) {
            throw new ValidationException('Trenutna lozinka nije tačna');
        }
        $this->setPassword($id, $data);
    }

    public function setPassword(int $id, array $data): void
    {
        $password = Validator::password($data['password'] ?? null);
        if (($data['password_repeat'] ?? null) !== $password) {
            throw new ValidationException('Lozinke se ne poklapaju');
        }
        $this->dao->update($id, ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
    }

    public function uploadAvatar(int $id, mixed $file, array $currentUser): array
    {
        $user = $this->getById($id);
        $this->checkSelfOrAdmin($id, $currentUser);
        $path = ImageUpload::store($file);
        $this->dao->update($id, ['avatar_path' => $path]);
        ImageUpload::remove($user['avatar_path']);
        return $this->getById($id);
    }

    public function changeStatus(int $id, mixed $status, array $currentUser): array
    {
        $user = $this->getById($id);
        $status = Validator::oneOf($status, 'Status', self::STATUSES);
        if ($user['role'] === Roles::ADMIN) {
            throw new ValidationException('Admin se ne može blokirati');
        }
        if ($currentUser['role'] === Roles::PHOTOGRAPHER && $user['role'] !== Roles::CLIENT) {
            throw new ForbiddenException('Fotograf može blokirati samo klijente');
        }
        $this->dao->update($id, ['status' => $status]);
        return $this->getById($id);
    }

    public function changeRole(int $id, mixed $role): array
    {
        $user = $this->getById($id);
        $role = Validator::oneOf($role, 'Uloga', self::CHANGEABLE_ROLES);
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
        ImageUpload::remove($user['avatar_path']);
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

    private function validate(array $data, ?int $id): array
    {
        Validator::required($data, ['name' => 'Ime i prezime', 'email' => 'Email']);
        $name = Validator::text($data['name'], 'Ime i prezime', 2, 100);
        $email = Validator::email($data['email']);

        $existing = $this->userDao->getByEmail($email);
        if ($existing !== null && (int) $existing['id'] !== $id) {
            throw new ValidationException('Račun s ovim emailom već postoji');
        }

        return [
            'name'  => $name,
            'email' => $email,
            'phone' => Validator::phone($data['phone'] ?? null),
        ];
    }
}
