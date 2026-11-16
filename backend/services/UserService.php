<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';

class UserService extends BaseService
{
    private const ROLES = ['client', 'photographer'];
    private const STATUSES = ['active', 'banned'];

    private UserDao $userDao;

    public function __construct()
    {
        $this->userDao = new UserDao();
        parent::__construct($this->userDao);
    }

    public function getAll(): array
    {
        return array_map(fn(array $u): array => $this->hidePassword($u), $this->dao->getAll());
    }

    public function getByRole(string $role): array
    {
        if (!in_array($role, ['client', 'photographer', 'admin'], true)) {
            throw new InvalidArgumentException('Uloga mora biti client, photographer ili admin');
        }
        return array_map(fn(array $u): array => $this->hidePassword($u), $this->userDao->getByRole($role));
    }

    public function getById(int $id): ?array
    {
        $user = parent::getById($id);
        return $user === null ? null : $this->hidePassword($user);
    }

    public function create(array $data): array
    {
        $clean = $this->validate($data, null);

        $password = (string) ($data['password'] ?? '');
        if (mb_strlen($password) < 8) {
            throw new InvalidArgumentException('Lozinka mora imati najmanje 8 znakova');
        }

        $clean['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        $clean['role'] = 'client';
        $clean['status'] = 'active';

        return $this->hidePassword($this->dao->insert($clean));
    }

    public function update(int $id, array $data): ?array
    {
        if ($this->getById($id) === null) {
            return null;
        }
        $this->dao->update($id, $this->validate($data, $id));
        return $this->getById($id);
    }

    public function changeStatus(int $id, string $status): ?array
    {
        $user = $this->getById($id);
        if ($user === null) {
            return null;
        }
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Status mora biti active ili banned');
        }
        if ($user['role'] === 'admin') {
            throw new DomainException('Admin se ne može blokirati');
        }
        $this->dao->update($id, ['status' => $status]);
        return $this->getById($id);
    }

    public function changeRole(int $id, string $role): ?array
    {
        $user = $this->getById($id);
        if ($user === null) {
            return null;
        }
        if (!in_array($role, self::ROLES, true)) {
            throw new InvalidArgumentException('Uloga može biti samo client ili photographer');
        }
        if ($user['role'] === 'admin') {
            throw new DomainException('Ulogu admina nije moguće promijeniti');
        }
        $this->dao->update($id, ['role' => $role]);
        return $this->getById($id);
    }

    public function delete(int $id): bool
    {
        $user = $this->getById($id);
        if ($user !== null && $user['role'] === 'admin') {
            throw new DomainException('Admin se ne može obrisati');
        }
        return parent::delete($id);
    }

    private function hidePassword(array $user): array
    {
        unset($user['password_hash']);
        return $user;
    }

    private function validate(array $data, ?int $id): array
    {
        $name = trim($data['name'] ?? '');
        if ($name === '') {
            throw new InvalidArgumentException('Ime i prezime je obavezno');
        }
        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('Ime je predugo (max 100 znakova)');
        }

        $email = strtolower(trim($data['email'] ?? ''));
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Email nije ispravan');
        }
        $existing = $this->userDao->getByEmail($email);
        if ($existing !== null && (int) $existing['id'] !== $id) {
            throw new InvalidArgumentException('Račun s ovim emailom već postoji');
        }

        $phone = trim($data['phone'] ?? '');
        if ($phone !== '' && !preg_match('/^[0-9 +\/-]{6,30}$/', $phone)) {
            throw new InvalidArgumentException('Broj telefona nije ispravan');
        }

        return [
            'name'  => $name,
            'email' => $email,
            'phone' => $phone ?: null,
        ];
    }
}
