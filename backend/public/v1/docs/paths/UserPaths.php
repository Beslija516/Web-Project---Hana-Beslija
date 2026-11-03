<?php

use OpenApi\Attributes as OA;

class UserPaths
{
    #[OA\Get(
        path: '/users',
        tags: ['users'],
        summary: 'Svi korisnici',
        parameters: [
            new OA\Parameter(name: 'role', in: 'query', required: false, description: 'Filter po ulozi', example: 'client', schema: new OA\Schema(type: 'string', enum: ['admin', 'photographer', 'client']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Svi korisnici, bez lozinke', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/User'))),
            new OA\Response(response: 400, description: 'Nepoznata uloga', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getUsers() {}

    #[OA\Get(
        path: '/users/{id}',
        tags: ['users'],
        summary: 'Jedan korisnik',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getUsersById() {}

    #[OA\Post(
        path: '/users',
        tags: ['users'],
        summary: 'Registracija (uloga je uvijek client)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UserCreate')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postUsers() {}

    #[OA\Put(
        path: '/users/{id}',
        tags: ['users'],
        summary: 'Izmijeni korisnika',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/UserInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili email već postoji', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putUsersById() {}

    #[OA\Delete(
        path: '/users/{id}',
        tags: ['users'],
        summary: 'Obriši korisnika',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, description: 'Admin se ne može obrisati', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deleteUsersById() {}

    #[OA\Get(
        path: '/users/{id}/bookings',
        tags: ['users'],
        summary: 'Zahtjevi jednog korisnika',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Zahtjevi korisnika', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Booking'))),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getUsersByIdBookings() {}

    #[OA\Patch(
        path: '/users/{id}/status',
        tags: ['users'],
        summary: 'Blokiraj ili odblokiraj korisnika',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['status'], properties: [new OA\Property(property: 'status', type: 'string', enum: ['active', 'banned'], example: 'banned')])),
        responses: [
            new OA\Response(response: 200, description: 'Status promijenjen', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Nepoznat status ili admin', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function patchUsersByIdStatus() {}

    #[OA\Patch(
        path: '/users/{id}/role',
        tags: ['users'],
        summary: 'Promijeni ulogu korisnika',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['role'], properties: [new OA\Property(property: 'role', type: 'string', enum: ['client', 'photographer'], example: 'photographer')])),
        responses: [
            new OA\Response(response: 200, description: 'Uloga promijenjena', content: new OA\JsonContent(ref: '#/components/schemas/User')),
            new OA\Response(response: 400, description: 'Nepoznata uloga ili admin', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Korisnik nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function patchUsersByIdRole() {}
}
