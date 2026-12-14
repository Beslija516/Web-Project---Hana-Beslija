<?php

use OpenApi\Attributes as OA;

class PricingListPaths
{
    #[OA\Get(
        path: '/pricing-list',
        tags: ['pricing-list'],
        summary: 'Svi zapisi (pricing-list)',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Lista', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/PricingItem')))
        ]
    )]
    public function getPricingList() {}

    #[OA\Get(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Jedan zapis',
        security: [],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getPricingListById() {}

    #[OA\Post(
        path: '/pricing-list',
        tags: ['pricing-list'],
        summary: 'Novi zapis (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PricingItemInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postPricingList() {}

    #[OA\Put(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Izmijeni zapis (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PricingItemInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putPricingListById() {}

    #[OA\Delete(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Obriši zapis (fotograf i admin)',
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
    public function deletePricingListById() {}
}
