<?php

use OpenApi\Attributes as OA;

#[OA\Info(title: 'Emir Sijerčić Photography API', version: '1.0', description: 'REST API za portfolio, galerije, cjenovnik, zahtjeve za termin, recenzije i najave. Prijava: POST /auth/login, kopiraj token i klikni Authorize.')]
#[OA\Server(url: API_BASE_URL, description: 'Ovaj server')]
#[OA\SecurityScheme(securityScheme: 'bearerAuth', type: 'http', scheme: 'bearer', bearerFormat: 'JWT')]
#[OA\OpenApi(security: [['bearerAuth' => []]])]

#[OA\Response(response: 'Unauthorized', description: 'Token nedostaje, nije ispravan ili je istekao', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]
#[OA\Response(response: 'Forbidden', description: 'Uloga nema dozvolu, zapis nije vaš ili je račun blokiran', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]
#[OA\Response(response: 'BadRequest', description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]
#[OA\Response(response: 'NotFound', description: 'Zapis nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))]

#[OA\Schema(schema: 'Error', properties: [
    new OA\Property(property: 'error', type: 'string', example: 'Tema nije pronađena'),
])]
#[OA\Schema(schema: 'Message', properties: [
    new OA\Property(property: 'message', type: 'string', example: 'Tema obrisana'),
])]

#[OA\Schema(schema: 'LoginInput', required: ['email', 'password'], properties: [
    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'emir@photo.ba'),
    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'emir1234'),
])]
#[OA\Schema(schema: 'RegisterInput', required: ['name', 'email', 'password', 'password_repeat'], properties: [
    new OA\Property(property: 'name', type: 'string', maxLength: 100, example: 'Test Klijent'),
    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'test@example.com'),
    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '061 555 555'),
    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'tajna1234'),
    new OA\Property(property: 'password_repeat', type: 'string', format: 'password', example: 'tajna1234'),
])]
#[OA\Schema(schema: 'AuthResponse', properties: [
    new OA\Property(property: 'user', ref: '#/components/schemas/User'),
    new OA\Property(property: 'token', type: 'string', example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...'),
])]
#[OA\Schema(schema: 'PasswordChangeInput', required: ['current_password', 'password', 'password_repeat'], properties: [
    new OA\Property(property: 'current_password', type: 'string', format: 'password', example: 'klijent123'),
    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'novaLozinka1'),
    new OA\Property(property: 'password_repeat', type: 'string', format: 'password', example: 'novaLozinka1'),
])]
#[OA\Schema(schema: 'PasswordResetInput', required: ['token', 'password', 'password_repeat'], properties: [
    new OA\Property(property: 'token', type: 'string', example: '64 hex znaka iz linka u emailu'),
    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'novaLozinka1'),
    new OA\Property(property: 'password_repeat', type: 'string', format: 'password', example: 'novaLozinka1'),
])]

#[OA\Schema(schema: 'ThemeInput', required: ['category_name'], properties: [
    new OA\Property(property: 'category_name', type: 'string', maxLength: 100, example: 'Vjenčanja'),
    new OA\Property(property: 'slug', type: 'string', pattern: '^[a-z0-9-]+$', example: 'vjencanja', description: 'Ako se ne pošalje, pravi se iz naziva'),
    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Vjenčanja od pripreme do zabave.'),
    new OA\Property(property: 'color', type: 'string', pattern: '^#[0-9a-fA-F]{6}$', example: '#ff6b9d'),
])]
#[OA\Schema(schema: 'Theme', allOf: [new OA\Schema(ref: '#/components/schemas/ThemeInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 5),
    new OA\Property(property: 'photo_count', type: 'integer', example: 6, description: 'Samo u GET /themes'),
    new OA\Property(property: 'cover_path', type: 'string', nullable: true, example: 'assets/img/koncerti-6-l.jpg', description: 'Samo u GET /themes'),
])]

#[OA\Schema(schema: 'PricingItemInput', required: ['service_name', 'price'], properties: [
    new OA\Property(property: 'service_name', type: 'string', maxLength: 100, example: 'Krštenje'),
    new OA\Property(property: 'price', type: 'number', format: 'float', minimum: 0.01, example: 200),
    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Fotografisanje krštenja.'),
    new OA\Property(property: 'included_features', type: 'string', nullable: true, example: '2 sata snimanja, 50 obrađenih fotografija'),
])]
#[OA\Schema(schema: 'PricingItem', allOf: [new OA\Schema(ref: '#/components/schemas/PricingItemInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
])]

#[OA\Schema(schema: 'AnnouncementInput', required: ['title', 'content'], properties: [
    new OA\Property(property: 'title', type: 'string', maxLength: 150, example: 'Slobodni termini u decembru'),
    new OA\Property(property: 'content', type: 'string', example: 'Još ima slobodnih vikend termina.'),
    new OA\Property(property: 'is_active', type: 'boolean', example: true),
])]
#[OA\Schema(schema: 'Announcement', allOf: [new OA\Schema(ref: '#/components/schemas/AnnouncementInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'author_id', type: 'integer', example: 2, description: 'Uzima se iz JWT tokena'),
    new OA\Property(property: 'author_name', type: 'string', example: 'Emir Sijerčić'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
])]

#[OA\Schema(schema: 'PhotoInput', required: ['theme_id', 'title'], properties: [
    new OA\Property(property: 'theme_id', type: 'integer', example: 1),
    new OA\Property(property: 'title', type: 'string', maxLength: 150, example: 'Koncert 7'),
    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Nastup uživo'),
    new OA\Property(property: 'is_featured', type: 'boolean', example: false, description: 'Prikaz u slideshowu na početnoj, najviše 4'),
])]
#[OA\Schema(schema: 'PhotoUpload', required: ['photo', 'theme_id', 'title'], properties: [
    new OA\Property(property: 'photo', type: 'string', format: 'binary', description: 'JPG, PNG ili WEBP, najviše 8 MB'),
    new OA\Property(property: 'theme_id', type: 'integer', example: 1),
    new OA\Property(property: 'title', type: 'string', example: 'Koncert 7'),
    new OA\Property(property: 'description', type: 'string', example: 'Nastup uživo'),
    new OA\Property(property: 'is_featured', type: 'string', enum: ['0', '1'], example: '0'),
])]
#[OA\Schema(schema: 'Photo', allOf: [new OA\Schema(ref: '#/components/schemas/PhotoInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'path', type: 'string', example: 'assets/uploads/3f2c9a1b7d8e4f6a0b1c2d3e4f5a6b7c.jpg'),
    new OA\Property(property: 'upload_date', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
    new OA\Property(property: 'category_name', type: 'string', example: 'Koncerti'),
    new OA\Property(property: 'slug', type: 'string', example: 'koncerti'),
    new OA\Property(property: 'color', type: 'string', example: '#a78bfa'),
])]

#[OA\Schema(schema: 'ReviewInput', required: ['rating', 'comment'], properties: [
    new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
    new OA\Property(property: 'comment', type: 'string', minLength: 10, maxLength: 500, example: 'Odlične fotografije, sve preporuke!'),
])]
#[OA\Schema(schema: 'Review', allOf: [new OA\Schema(ref: '#/components/schemas/ReviewInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'user_id', type: 'integer', example: 3, description: 'Uzima se iz JWT tokena'),
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'approved', 'hidden'], example: 'pending'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
    new OA\Property(property: 'user_name', type: 'string', example: 'Amra Hodžić'),
])]
#[OA\Schema(schema: 'ReviewSummary', properties: [
    new OA\Property(property: 'count', type: 'integer', example: 2),
    new OA\Property(property: 'average', type: 'number', format: 'float', example: 4.5),
    new OA\Property(property: 'distribution', type: 'object', example: ['5' => 1, '4' => 1, '3' => 0, '2' => 0, '1' => 0]),
])]

#[OA\Schema(schema: 'UserInput', required: ['name', 'email'], properties: [
    new OA\Property(property: 'name', type: 'string', maxLength: 100, example: 'Amra Hodžić'),
    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'amra@example.com'),
    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '061 555 555'),
])]
#[OA\Schema(schema: 'User', allOf: [new OA\Schema(ref: '#/components/schemas/UserInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 3),
    new OA\Property(property: 'role', type: 'string', enum: ['admin', 'photographer', 'client'], example: 'client'),
    new OA\Property(property: 'status', type: 'string', enum: ['active', 'banned'], example: 'active'),
    new OA\Property(property: 'avatar_path', type: 'string', nullable: true, example: null),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
])]

#[OA\Schema(schema: 'BookingInput', required: ['location', 'event_datetime'], properties: [
    new OA\Property(property: 'pricing_id', type: 'integer', nullable: true, example: 2),
    new OA\Property(property: 'location', type: 'string', maxLength: 150, example: 'Ilidža, Sarajevo'),
    new OA\Property(property: 'event_datetime', type: 'string', example: '2027-02-20T18:00', description: 'Y-m-d\TH:i ili Y-m-d H:i:s, mora biti u budućnosti'),
    new OA\Property(property: 'budget', type: 'number', format: 'float', nullable: true, example: 250),
    new OA\Property(property: 'requirements', type: 'string', nullable: true, example: 'Rođendan za 30 osoba.'),
])]
#[OA\Schema(schema: 'Booking', allOf: [new OA\Schema(ref: '#/components/schemas/BookingInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'user_id', type: 'integer', example: 3, description: 'Uzima se iz JWT tokena'),
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'pending'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
    new OA\Property(property: 'client_name', type: 'string', example: 'Amra Hodžić'),
    new OA\Property(property: 'client_email', type: 'string', example: 'amra@example.com'),
    new OA\Property(property: 'client_phone', type: 'string', example: '062 333 333'),
    new OA\Property(property: 'service_name', type: 'string', nullable: true, example: 'Rođendan'),
    new OA\Property(property: 'email_sent', type: 'boolean', example: true, description: 'Samo nakon POST /bookings i PATCH status: da li je Mailtrap poslao email klijentu'),
])]
#[OA\Schema(schema: 'EmailResult', properties: [
    new OA\Property(property: 'sent', type: 'boolean', example: true),
    new OA\Property(property: 'to', type: 'string', format: 'email', example: 'amra@example.com'),
    new OA\Property(property: 'booking_status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'accepted'),
])]

#[OA\Schema(schema: 'AboutInput', properties: [
    new OA\Property(property: 'bio', type: 'string', nullable: true, example: 'Emir Sijerčić je fotograf iz Sarajeva.'),
    new OA\Property(property: 'years_experience', type: 'integer', example: 8),
    new OA\Property(property: 'events_count', type: 'integer', example: 350),
    new OA\Property(property: 'clients_count', type: 'integer', example: 200),
])]
#[OA\Schema(schema: 'About', allOf: [new OA\Schema(ref: '#/components/schemas/AboutInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'photo_path', type: 'string', nullable: true, example: 'assets/img/portreti-2-l.jpg'),
    new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', example: '2026-11-25 12:00:00'),
])]

#[OA\Schema(schema: 'LogEntry', properties: [
    new OA\Property(property: 'time', type: 'string', example: '2026-12-01 14:05:12'),
    new OA\Property(property: 'level', type: 'string', example: 'INFO'),
    new OA\Property(property: 'message', type: 'string', example: 'GET /themes 200 user=- role=- 12ms'),
])]
#[OA\Schema(schema: 'BookingStatusInput', required: ['status'], properties: [
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'accepted'),
])]
#[OA\Schema(schema: 'ReviewStatusInput', required: ['status'], properties: [
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'approved', 'hidden'], example: 'approved'),
])]
#[OA\Schema(schema: 'UserStatusInput', required: ['status'], properties: [
    new OA\Property(property: 'status', type: 'string', enum: ['active', 'banned'], example: 'banned'),
])]
#[OA\Schema(schema: 'UserRoleInput', required: ['role'], properties: [
    new OA\Property(property: 'role', type: 'string', enum: ['client', 'photographer'], example: 'photographer'),
])]
#[OA\Schema(schema: 'ForgotPasswordInput', required: ['email'], properties: [
    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'amra@example.com'),
])]
#[OA\Schema(schema: 'UserCreateInput', allOf: [new OA\Schema(ref: '#/components/schemas/UserInput')], required: ['password'], properties: [
    new OA\Property(property: 'password', type: 'string', format: 'password', example: 'tajna1234'),
    new OA\Property(property: 'role', type: 'string', enum: ['client', 'photographer'], example: 'photographer'),
])]
#[OA\Schema(schema: 'PhotoCommentInput', required: ['comment'], properties: [
    new OA\Property(property: 'comment', type: 'string', minLength: 2, maxLength: 500, example: 'Prelijepa fotografija!'),
])]
#[OA\Schema(schema: 'PhotoComment', allOf: [new OA\Schema(ref: '#/components/schemas/PhotoCommentInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'photo_id', type: 'integer', example: 6),
    new OA\Property(property: 'user_id', type: 'integer', example: 3, description: 'Uzima se iz JWT tokena'),
    new OA\Property(property: 'user_name', type: 'string', example: 'Amra Hodžić'),
    new OA\Property(property: 'user_avatar', type: 'string', nullable: true, example: null),
    new OA\Property(property: 'photo_title', type: 'string', example: 'Koncert 6'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-11-02 18:10:00'),
])]
class OpenApiSpec {}
