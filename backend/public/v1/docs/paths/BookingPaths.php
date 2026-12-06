<?php

use OpenApi\Attributes as OA;

class BookingPaths
{
    #[OA\Get(
        path: '/bookings/busy-days',
        tags: ['bookings'],
        summary: 'Zauzeti dani (prihvaćeni termini), bez ličnih podataka',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Datumi', content: new OA\JsonContent(type: 'array', items: new OA\Items(type: 'string', format: 'date'), example: ['2026-12-12']))
        ]
    )]
    public function getBookingsBusyDays() {}

    #[OA\Get(
        path: '/bookings',
        tags: ['bookings'],
        summary: 'Zahtjevi (klijent samo svoje, fotograf i admin sve)',
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, example: 'pending', schema: new OA\Schema(type: 'string', enum: ['pending', 'accepted', 'rejected']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Zahtjevi', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Booking'))),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getBookings() {}

    #[OA\Get(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Jedan zahtjev (klijent samo svoj)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getBookingsById() {}

    #[OA\Post(
        path: '/bookings',
        tags: ['bookings'],
        summary: 'Novi zahtjev, klijent iz tokena, email potvrda (klijent i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/BookingInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postBookings() {}

    #[OA\Put(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Izmijeni zahtjev na čekanju (vlasnik ili admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 2, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/BookingInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putBookingsById() {}

    #[OA\Patch(
        path: '/bookings/{id}/status',
        tags: ['bookings'],
        summary: 'Prihvati ili odbij zahtjev, email klijentu (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 2, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/BookingStatusInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function patchBookingsStatus() {}

    #[OA\Post(
        path: '/bookings/{id}/email',
        tags: ['bookings'],
        summary: 'Ponovo pošalji email o statusu (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Poslano', content: new OA\JsonContent(ref: '#/components/schemas/EmailResult')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound'),
            new OA\Response(response: 503, description: 'Mailtrap nije dostupan', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postBookingsEmail() {}

    #[OA\Delete(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Otkaži zahtjev (vlasnik dok je na čekanju, admin uvijek)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 2, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function deleteBookingsById() {}
}
