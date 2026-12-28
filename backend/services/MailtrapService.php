<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../utils/exceptions.php';
require_once __DIR__ . '/../utils/Logger.php';

class MailtrapService
{
    private const UNAVAILABLE = 'Email trenutno nije moguće poslati. Pokušaj ponovo kasnije.';

    public function send(string $toEmail, string $toName, string $subject, string $text, string $category = 'Booking', string $html = ''): array
    {
        $isSandbox = str_contains(Config::MAILTRAP_URL(), 'sandbox');
        if (Config::MAILTRAP_API_KEY() === '' || ($isSandbox && Config::MAILTRAP_INBOX_ID() === '')) {
            Logger::error('EXTERNAL Mailtrap FAILED API key or inbox id missing in config.php');
            throw new ExternalServiceException(self::UNAVAILABLE);
        }

        $email = [
            'from'     => ['email' => Config::MAILTRAP_FROM(), 'name' => Config::MAILTRAP_FROM_NAME()],
            'to'       => [['email' => $toEmail, 'name' => $toName]],
            'subject'  => $subject,
            'text'     => $text,
            'category' => $category,
        ];
        if ($html !== '') {
            $email['html'] = $html;
        }
        $payload = json_encode($email);

        $curl = curl_init(Config::MAILTRAP_URL() . ($isSandbox ? Config::MAILTRAP_INBOX_ID() : ''));
        curl_setopt_array($curl, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT        => Config::MAILTRAP_TIMEOUT(),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . Config::MAILTRAP_API_KEY(),
                'Content-Type: application/json',
                'Accept: application/json',
            ],
        ]);

        $body = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $curlError = curl_error($curl);

        if ($body === false) {
            Logger::error('EXTERNAL Mailtrap FAILED no answer (' . $curlError . ')');
            throw new ExternalServiceException(self::UNAVAILABLE);
        }
        if ($status !== 200) {
            Logger::error('EXTERNAL Mailtrap FAILED HTTP ' . $status . ' ' . substr((string) $body, 0, 200));
            throw new ExternalServiceException(self::UNAVAILABLE);
        }
        $data = json_decode($body, true);
        if (!is_array($data) || empty($data['success'])) {
            Logger::error('EXTERNAL Mailtrap FAILED unexpected answer ' . substr((string) $body, 0, 200));
            throw new ExternalServiceException(self::UNAVAILABLE);
        }

        Logger::info("EXTERNAL Mailtrap OK HTTP $status to=$toEmail");
        return [
            'sent' => true,
            'to'   => $toEmail,
        ];
    }
}
