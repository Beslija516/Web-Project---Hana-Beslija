<?php
require_once __DIR__ . '/exceptions.php';

class ImageUpload
{
    const MAX_FILE_SIZE = 8 * 1024 * 1024;
    const MAX_PIXELS = 50000000;
    const ALLOWED_TYPES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    const UPLOAD_DIR = __DIR__ . '/../../frontend/assets/uploads/';
    const UPLOAD_PATH = 'assets/uploads/';

    public static function store(mixed $file): string
    {
        if (!is_array($file) || !isset($file['error']) || is_array($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
            throw new ValidationException('Fotografija je obavezna');
        }
        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new ValidationException('Upload nije uspio, fotografija je možda prevelika (max 8 MB)');
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            throw new ValidationException('Upload nije uspio');
        }
        if ($file['size'] <= 0 || $file['size'] > self::MAX_FILE_SIZE) {
            throw new ValidationException('Fotografija je prevelika (max 8 MB)');
        }

        $info = @getimagesize($file['tmp_name']);
        $mime = class_exists('finfo') ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : ($info['mime'] ?? '');
        if (!isset(self::ALLOWED_TYPES[$mime]) || $info === false || $info['mime'] !== $mime) {
            throw new ValidationException('Fotografija mora biti JPG, PNG ili WEBP');
        }
        if ($info[0] < 1 || $info[1] < 1 || $info[0] * $info[1] > self::MAX_PIXELS) {
            throw new ValidationException('Fotografija ima neispravne dimenzije');
        }

        if (!is_dir(self::UPLOAD_DIR)) {
            mkdir(self::UPLOAD_DIR, 0755, true);
        }
        $name = bin2hex(random_bytes(16)) . '.' . self::ALLOWED_TYPES[$mime];
        if (!move_uploaded_file($file['tmp_name'], self::UPLOAD_DIR . $name)) {
            throw new RuntimeException('Could not save the uploaded file');
        }
        chmod(self::UPLOAD_DIR . $name, 0644);
        return self::UPLOAD_PATH . $name;
    }

    public static function remove(?string $path): void
    {
        if ($path === null || !preg_match('#^assets/uploads/[a-f0-9]{32}\.(jpg|png|webp)$#', $path)) {
            return;
        }
        $file = self::UPLOAD_DIR . basename($path);
        if (is_file($file)) {
            unlink($file);
        }
    }
}
