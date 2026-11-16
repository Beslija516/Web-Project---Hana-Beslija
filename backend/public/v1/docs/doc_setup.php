<?php

use OpenApi\Attributes as OA;

#[OA\Info(title: 'Emir Sijerčić Photography API', version: '1.0', description: 'REST API za portfolio, galerije, cjenovnik, zahtjeve za termin, recenzije i najave.')]
#[OA\Server(url: API_BASE_URL, description: 'Ovaj server')]

#[OA\Schema(schema: 'Error', properties: [
    new OA\Property(property: 'error', type: 'string', example: 'Tema nije pronađena'),
])]
#[OA\Schema(schema: 'Message', properties: [
    new OA\Property(property: 'message', type: 'string', example: 'Tema obrisana'),
])]

#[OA\Schema(schema: 'ThemeInput', required: ['category_name', 'slug'], properties: [
    new OA\Property(property: 'category_name', type: 'string', maxLength: 100, example: 'Vjenčanja'),
    new OA\Property(property: 'slug', type: 'string', pattern: '^[a-z0-9-]+$', example: 'vjencanja'),
    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Vjenčanja od pripreme do zabave.'),
    new OA\Property(property: 'color', type: 'string', pattern: '^#[0-9a-fA-F]{6}$', example: '#ff6b9d'),
])]
#[OA\Schema(schema: 'Theme', allOf: [new OA\Schema(ref: '#/components/schemas/ThemeInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 5),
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
#[OA\Schema(schema: 'AnnouncementCreate', allOf: [new OA\Schema(ref: '#/components/schemas/AnnouncementInput')], required: ['author_id'], properties: [
    new OA\Property(property: 'author_id', type: 'integer', example: 2, description: 'Fotograf ili admin. Od Milestone 4 dolazi iz JWT tokena.'),
])]
#[OA\Schema(schema: 'Announcement', allOf: [new OA\Schema(ref: '#/components/schemas/AnnouncementCreate')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'author_name', type: 'string', example: 'Emir Sijerčić'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
])]

#[OA\Schema(schema: 'PhotoInput', required: ['theme_id', 'path', 'title'], properties: [
    new OA\Property(property: 'theme_id', type: 'integer', example: 1),
    new OA\Property(property: 'path', type: 'string', example: 'assets/img/koncerti-1-l.jpg', description: 'JPG, PNG ili WEBP'),
    new OA\Property(property: 'title', type: 'string', maxLength: 150, example: 'Koncert 7'),
    new OA\Property(property: 'description', type: 'string', nullable: true, example: 'Nastup uživo'),
    new OA\Property(property: 'is_featured', type: 'boolean', example: false, description: 'Prikaz u slideshowu na početnoj, najviše 4'),
])]
#[OA\Schema(schema: 'Photo', allOf: [new OA\Schema(ref: '#/components/schemas/PhotoInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'upload_date', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
    new OA\Property(property: 'category_name', type: 'string', example: 'Koncerti'),
])]

#[OA\Schema(schema: 'ReviewInput', required: ['rating'], properties: [
    new OA\Property(property: 'rating', type: 'integer', minimum: 1, maximum: 5, example: 5),
    new OA\Property(property: 'comment', type: 'string', maxLength: 1000, nullable: true, example: 'Odlične fotografije!'),
])]
#[OA\Schema(schema: 'ReviewCreate', allOf: [new OA\Schema(ref: '#/components/schemas/ReviewInput')], required: ['user_id'], properties: [
    new OA\Property(property: 'user_id', type: 'integer', example: 4, description: 'Od Milestone 4 dolazi iz JWT tokena.'),
])]
#[OA\Schema(schema: 'Review', allOf: [new OA\Schema(ref: '#/components/schemas/ReviewCreate')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'approved', 'hidden'], example: 'pending'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
])]
#[OA\Schema(schema: 'ReviewAverage', properties: [
    new OA\Property(property: 'count', type: 'integer', example: 2),
    new OA\Property(property: 'average', type: 'number', format: 'float', example: 4.5),
])]

#[OA\Schema(schema: 'UserInput', required: ['name', 'email'], properties: [
    new OA\Property(property: 'name', type: 'string', maxLength: 100, example: 'Test Klijent'),
    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'test@example.com'),
    new OA\Property(property: 'phone', type: 'string', nullable: true, example: '061 555 555'),
])]
#[OA\Schema(schema: 'UserCreate', allOf: [new OA\Schema(ref: '#/components/schemas/UserInput')], required: ['password'], properties: [
    new OA\Property(property: 'password', type: 'string', format: 'password', minLength: 8, example: 'tajna1234'),
])]
#[OA\Schema(schema: 'User', allOf: [new OA\Schema(ref: '#/components/schemas/UserInput')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 6),
    new OA\Property(property: 'role', type: 'string', enum: ['admin', 'photographer', 'client'], example: 'client'),
    new OA\Property(property: 'status', type: 'string', enum: ['active', 'banned'], example: 'active'),
    new OA\Property(property: 'avatar_path', type: 'string', nullable: true, example: null),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
])]

#[OA\Schema(schema: 'BookingInput', required: ['location', 'event_datetime'], properties: [
    new OA\Property(property: 'pricing_id', type: 'integer', nullable: true, example: 2),
    new OA\Property(property: 'location', type: 'string', maxLength: 150, example: 'Ilidža, Sarajevo'),
    new OA\Property(property: 'event_datetime', type: 'string', example: '2026-12-20T18:00', description: 'Y-m-d\TH:i ili Y-m-d H:i:s, mora biti u budućnosti'),
    new OA\Property(property: 'budget', type: 'number', format: 'float', nullable: true, example: 250),
    new OA\Property(property: 'requirements', type: 'string', nullable: true, example: 'Rođendan za 30 osoba.'),
])]
#[OA\Schema(schema: 'BookingCreate', allOf: [new OA\Schema(ref: '#/components/schemas/BookingInput')], required: ['user_id'], properties: [
    new OA\Property(property: 'user_id', type: 'integer', example: 3, description: 'Od Milestone 4 dolazi iz JWT tokena.'),
])]
#[OA\Schema(schema: 'Booking', allOf: [new OA\Schema(ref: '#/components/schemas/BookingCreate')], properties: [
    new OA\Property(property: 'id', type: 'integer', example: 1),
    new OA\Property(property: 'status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'pending'),
    new OA\Property(property: 'created_at', type: 'string', format: 'date-time', example: '2026-10-29 14:28:04'),
    new OA\Property(property: 'client_name', type: 'string', example: 'Amra Hodžić', description: 'Samo u GET /bookings'),
    new OA\Property(property: 'client_email', type: 'string', example: 'amra@example.com', description: 'Samo u GET /bookings'),
    new OA\Property(property: 'client_phone', type: 'string', example: '062 333 333', description: 'Samo u GET /bookings'),
    new OA\Property(property: 'service_name', type: 'string', example: 'Rođendan', description: 'Samo u GET /bookings'),
    new OA\Property(property: 'email_sent', type: 'boolean', example: true, description: 'Samo nakon POST /bookings i PATCH status: da li je Mailtrap poslao email klijentu'),
])]
#[OA\Schema(schema: 'EmailResult', properties: [
    new OA\Property(property: 'sent', type: 'boolean', example: true),
    new OA\Property(property: 'to', type: 'string', format: 'email', example: 'amra@example.com'),
    new OA\Property(property: 'booking_status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'accepted'),
])]
class OpenApiSpec {}
