<?php

use OpenApi\Attributes as OA;

class PhotoPaths
{
    #[OA\Get(
        path: '/photos',
        tags: ['photos'],
        summary: 'Sve fotografije',
        parameters: [
            new OA\Parameter(name: 'theme', in: 'query', required: false, description: 'Slug teme, npr. sport', example: 'sport', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'featured', in: 'query', required: false, description: '1 = samo fotografije za slideshow', example: '1', schema: new OA\Schema(type: 'string', enum: ['1']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sve fotografije s nazivom teme', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Photo'))),
            new OA\Response(response: 404, description: 'Tema iz ?theme ne postoji', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getPhotos() {}

    #[OA\Get(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Jedna fotografija',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 404, description: 'Fotografija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getPhotosById() {}

    #[OA\Post(
        path: '/photos',
        tags: ['photos'],
        summary: 'Nova fotografija',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PhotoInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postPhotos() {}

    #[OA\Put(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Izmijeni fotografiju',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PhotoInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili slideshow je pun', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Fotografija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putPhotosById() {}

    #[OA\Delete(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Obriši fotografiju',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Fotografija nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deletePhotosById() {}
}
