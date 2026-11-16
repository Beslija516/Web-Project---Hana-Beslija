<?php

use OpenApi\Attributes as OA;

class PricingListPaths
{
    #[OA\Get(
        path: '/pricing-list',
        tags: ['pricing-list'],
        summary: 'Svi paketi',
        responses: [
            new OA\Response(response: 200, description: 'Svi paketi, od najjeftinijeg', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/PricingItem')))
        ]
    )]
    public function getPricingList() {}

    #[OA\Get(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Jedan paket',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 404, description: 'Paket nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getPricingListById() {}

    #[OA\Post(
        path: '/pricing-list',
        tags: ['pricing-list'],
        summary: 'Novi paket',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PricingItemInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postPricingList() {}

    #[OA\Put(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Izmijeni paket',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PricingItemInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/PricingItem')),
            new OA\Response(response: 400, description: 'Neispravni podaci', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Paket nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putPricingListById() {}

    #[OA\Delete(
        path: '/pricing-list/{id}',
        tags: ['pricing-list'],
        summary: 'Obriši paket',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Paket nije pronađen', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deletePricingListById() {}
}
