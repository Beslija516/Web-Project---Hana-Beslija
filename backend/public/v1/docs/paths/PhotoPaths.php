<?php

use OpenApi\Attributes as OA;

class PhotoPaths
{
    #[OA\Get(
        path: '/photos',
        tags: ['photos'],
        summary: 'Sve fotografije, ili po temi, ili samo slideshow',
        security: [],
        parameters: [
            new OA\Parameter(name: 'theme', in: 'query', required: false, description: 'Slug teme', example: 'koncerti', schema: new OA\Schema(type: 'string')),
            new OA\Parameter(name: 'featured', in: 'query', required: false, description: '1 = samo slideshow', schema: new OA\Schema(type: 'string', enum: ['1']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Fotografije', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Photo'))),
            new OA\Response(response: 404, description: 'Tema nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getPhotos() {}

    #[OA\Get(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Jedna fotografija',
        security: [],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getPhotosById() {}

    #[OA\Post(
        path: '/photos',
        tags: ['photos'],
        summary: 'Upload nove fotografije (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(ref: '#/components/schemas/PhotoUpload'))),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 400, description: 'Nema fotografije, pogrešan tip, prevelika ili slideshow pun', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postPhotos() {}

    #[OA\Put(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Izmijeni podatke o fotografiji (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PhotoInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Photo')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putPhotosById() {}

    #[OA\Delete(
        path: '/photos/{id}',
        tags: ['photos'],
        summary: 'Obriši fotografiju i datoteku (fotograf i admin)',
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
    public function deletePhotosById() {}
}
