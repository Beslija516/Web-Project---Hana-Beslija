<?php

use OpenApi\Attributes as OA;

class ReviewPaths
{
    #[OA\Get(
        path: '/reviews',
        tags: ['reviews'],
        summary: 'Sve recenzije',
        parameters: [
            new OA\Parameter(name: 'status', in: 'query', required: false, description: 'Filter po statusu', example: 'approved', schema: new OA\Schema(type: 'string', enum: ['pending', 'approved', 'hidden']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sve recenzije (ili po statusu, s imenom korisnika)', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Review'))),
            new OA\Response(response: 400, description: 'Nepoznat status', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getReviews() {}

    #[OA\Get(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Jedna recenzija',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 404, description: 'Recenzija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getReviewsById() {}

    #[OA\Post(
        path: '/reviews',
        tags: ['reviews'],
        summary: 'Nova recenzija (uvijek pending)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ReviewCreate')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postReviews() {}

    #[OA\Put(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Izmijeni recenziju (vraća se na pending)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ReviewInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, description: 'Neispravni podaci', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Recenzija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putReviewsById() {}

    #[OA\Delete(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Obriši recenziju',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Recenzija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deleteReviewsById() {}

    #[OA\Get(
        path: '/reviews/average',
        tags: ['reviews'],
        summary: 'Prosječna ocjena odobrenih recenzija',
        responses: [
            new OA\Response(response: 200, description: 'Broj i prosjek', content: new OA\JsonContent(ref: '#/components/schemas/ReviewAverage'))
        ]
    )]
    public function getReviewsAverage() {}

    #[OA\Patch(
        path: '/reviews/{id}/status',
        tags: ['reviews'],
        summary: 'Promijeni status recenzije (moderacija)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(required: ['status'], properties: [new OA\Property(property: 'status', type: 'string', enum: ['pending', 'approved', 'hidden'], example: 'approved')])),
        responses: [
            new OA\Response(response: 200, description: 'Status promijenjen', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, description: 'Nepoznat status', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Recenzija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function patchReviewsByIdStatus() {}
}
