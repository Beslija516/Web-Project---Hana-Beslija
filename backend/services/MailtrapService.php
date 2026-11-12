<?php
require_once __DIR__ . '/ExternalServiceException.php';

class MailtrapService
{
    private const UNAVAILABLE = 'Email trenutno nije moguće poslati. Pokušajte ponovo kasnije.';

    public function send(string $toEmail, string $toName, string $subject, string $text): array
    {
        if (Config::MAILTRAP_API_KEY() === '' || Config::MAILTRAP_INBOX_ID() === '') {
            error_log('Mailtrap: API key or inbox id is missing in config.php');
            throw new ExternalServiceException(self::UNAVAILABLE);
        }

        $payload = json_encode([
            'from'     => ['email' => Config::MAILTRAP_FROM(), 'name' => Config::MAILTRAP_FROM_NAME()],
            'to'       => [['email' => $toEmail, 'name' => $toName]],
            'subject'  => $subject,
            'text'     => $text,
            'category' => 'Booking',
        ]);

        $curl = curl_init(Config::MAILTRAP_URL() . Config::MAILTRAP_INBOX_ID());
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
            error_log('Mailtrap: no answer (' . $curlError . ')');
            throw new ExternalServiceException(self::UNAVAILABLE);
        }
        if ($status !== 200) {
            error_log('Mailtrap: HTTP ' . $status . ' ' . $body);
            throw new ExternalServiceException(self::UNAVAILABLE);
        }
        $data = json_decode($body, true);
        if (!is_array($data) || empty($data['success'])) {
            error_log('Mailtrap: unexpected answer ' . $body);
            throw new ExternalServiceException(self::UNAVAILABLE);
        }

        return [
            'sent' => true,
            'to'   => $toEmail,
        ];
    }
}
