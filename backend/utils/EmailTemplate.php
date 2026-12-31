<?php

class EmailTemplate
{
    private const SITE = 'fotografsarajevo.ba';
    private const PHONE = '066 743 868';
    private const THANKS = 'Hvala vam na povjerenju,';
    private const AUTHOR = 'Emir Sijerčić';

    public static function contactLine(): string
    {
        return 'Ukoliko imate pitanja, odgovorite na ovaj mail ili pošaljite Viber/WhatsApp poruku na broj telefona ' . self::PHONE . '.';
    }

    public static function text(string $name, string $message, array $details = [], string $note = ''): string
    {
        $rows = [];
        foreach ($details as $label => $value) {
            $rows[] = "$label: $value";
        }
        $footer = self::THANKS . "\n" . self::AUTHOR . "\n" . self::SITE;
        $parts = ['Pozdrav ' . self::firstName($name) . ',', $message, implode("\n", $rows), $note, $footer];
        return implode("\n\n", array_filter($parts, fn($part) => $part !== ''));
    }

    public static function html(string $name, string $message, array $details = [], string $note = '', string $link = '', string $linkText = ''): string
    {
        $rows = '';
        foreach ($details as $label => $value) {
            $rows .= '<tr><td style="padding:6px 16px 6px 0;color:#6b665c;font-size:14px;vertical-align:top;white-space:nowrap">' . self::escape($label)
                . '</td><td style="padding:6px 0;font-size:15px;font-weight:bold">' . self::escape($value) . '</td></tr>';
        }
        $table = $rows === '' ? '' : '<table role="presentation" cellpadding="0" cellspacing="0" style="width:100%;margin:0 0 24px;border-top:1px solid #e6e1d8;border-bottom:1px solid #e6e1d8">' . $rows . '</table>';
        $button = $link === '' ? '' : '<p style="margin:0 0 24px"><a href="' . self::escape($link) . '" style="display:inline-block;padding:12px 24px;border-radius:24px;background:#dc2a38;color:#ffffff;font-weight:bold;text-decoration:none">' . self::escape($linkText) . '</a></p>';
        $noteHtml = $note === '' ? '' : '<p style="margin:0 0 24px;color:#3a372f;font-size:15px">' . self::escape($note) . '</p>';

        return '<!DOCTYPE html><html lang="bs"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>'
            . '<body style="margin:0;padding:24px 12px;background:#f4f1ec;font-family:Arial,Helvetica,sans-serif;font-size:16px;line-height:1.6;color:#14130f">'
            . '<table role="presentation" cellpadding="0" cellspacing="0" align="center" style="width:100%;max-width:560px;margin:0 auto;background:#ffffff;border-radius:12px">'
            . '<tr><td style="padding:28px 28px 4px">'
            . '<p style="margin:0 0 16px;font-size:18px;font-weight:bold">Pozdrav ' . self::escape(self::firstName($name)) . ',</p>'
            . '<p style="margin:0 0 24px">' . nl2br(self::escape($message)) . '</p>'
            . $table . $button . $noteHtml
            . '</td></tr><tr><td style="padding:20px 28px 28px;border-top:3px solid #dc2a38">'
            . '<p style="margin:0 0 8px;color:#3a372f;font-size:15px">' . self::THANKS . '</p>'
            . '<p style="margin:0;font-size:18px;font-weight:bold">' . self::AUTHOR . '</p>'
            . '<p style="margin:4px 0 0;font-size:14px"><a href="https://' . self::SITE . '" style="color:#c01826;text-decoration:none">' . self::SITE . '</a></p>'
            . '</td></tr></table></body></html>';
    }

    private static function firstName(string $name): string
    {
        return preg_split('/\s+/u', trim($name))[0];
    }

    private static function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
