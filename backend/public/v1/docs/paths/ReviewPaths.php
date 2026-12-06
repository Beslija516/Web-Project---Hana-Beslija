<?php

use OpenApi\Attributes as OA;

class ReviewPaths
{
    #[OA\Get(
        path: '/reviews',
        tags: ['reviews'],
        summary: 'Odobrene recenzije',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Odobrene recenzije', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Review')))
        ]
    )]
    public function getReviews() {}

    #[OA\Get(
        path: '/reviews/summary',
        tags: ['reviews'],
        summary: 'Prosjek i raspodjela ocjena',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Sažetak', content: new OA\JsonContent(ref: '#/components/schemas/ReviewSummary'))
        ]
    )]
    public function getReviewsSummary() {}

    #[OA\Get(
        path: '/reviews/all',
        tags: ['reviews'],
        summary: 'Sve recenzije, za moderaciju (admin)',
        responses: [
            new OA\Response(response: 200, description: 'Sve recenzije', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Review'))),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getReviewsAll() {}

    #[OA\Get(
        path: '/reviews/mine',
        tags: ['reviews'],
        summary: 'Moja recenzija ili null',
        responses: [
            new OA\Response(response: 200, description: 'Moja recenzija', content: new OA\JsonContent(ref: '#/components/schemas/Review', nullable: true)),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getReviewsMine() {}

    #[OA\Get(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Jedna recenzija (vlasnik ili admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getReviewsById() {}

    #[OA\Post(
        path: '/reviews',
        tags: ['reviews'],
        summary: 'Nova recenzija (klijent ili admin, jedna po korisniku)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ReviewInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano, status pending', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postReviews() {}

    #[OA\Put(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Izmijeni recenziju (vlasnik ili admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ReviewInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putReviewsById() {}

    #[OA\Patch(
        path: '/reviews/{id}/status',
        tags: ['reviews'],
        summary: 'Odobri ili sakrij recenziju (admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ReviewStatusInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Review')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function patchReviewsStatus() {}

    #[OA\Delete(
        path: '/reviews/{id}',
        tags: ['reviews'],
        summary: 'Obriši recenziju (vlasnik ili admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function deleteReviewsById() {}
}
