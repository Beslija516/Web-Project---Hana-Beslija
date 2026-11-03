<?php

use OpenApi\Attributes as OA;

class BookingPaths
{
    #[OA\Get(
        path: '/bookings',
        tags: ['bookings'],
        summary: 'Svi zahtjevi',
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, description: 'Filter po statusu', example: 'pending', schema: new OA\Schema(type: 'string', enum: ['pending', 'accepted', 'rejected']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Svi zahtjevi s podacima o klijentu i paketu', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Booking'))),
            new OA\Response(response: 400, description: 'Nepoznat status', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getBookings() {}

    #[OA\Get(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Jedan zahtjev',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 404, description: 'Zahtjev nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getBookingsById() {}

    #[OA\Post(
        path: '/bookings',
        tags: ['bookings'],
        summary: 'Novi zahtjev za termin',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/BookingCreate')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postBookings() {}

    #[OA\Put(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Izmijeni zahtjev (samo na čekanju)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/BookingInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, description: 'Neispravni podaci, dan je zauzet ili zahtjev više nije na čekanju', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Zahtjev nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putBookingsById() {}

    #[OA\Delete(
        path: '/bookings/{id}',
        tags: ['bookings'],
        summary: 'Obriši zahtjev',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Zahtjev nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deleteBookingsById() {}

    #[OA\Patch(
        path: '/bookings/{id}/status',
        tags: ['bookings'],
        summary: 'Prihvati ili odbij zahtjev',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['status'], properties: [new OA\Property(property: 'status', type: 'string', enum: ['pending', 'accepted', 'rejected'], example: 'accepted')])),
        responses: [
            new OA\Response(response: 200, description: 'Status promijenjen', content: new OA\JsonContent(ref: '#/components/schemas/Booking')),
            new OA\Response(response: 400, description: 'Nepoznat status ili je dan zauzet', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Zahtjev nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function patchBookingsByIdStatus() {}
}
