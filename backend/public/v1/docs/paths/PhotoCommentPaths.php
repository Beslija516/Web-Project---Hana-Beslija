<?php

use OpenApi\Attributes as OA;

class PhotoCommentPaths
{
    #[OA\Get(
        path: '/photos/{id}/comments',
        tags: ['comments'],
        summary: 'Komentari jedne fotografije',
        security: [],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 6, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Komentari, najstariji prvi', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/PhotoComment'))),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getPhotoComments() {}

    #[OA\Post(
        path: '/photos/{id}/comments',
        tags: ['comments'],
        summary: 'Novi komentar, korisnik iz tokena (svaki prijavljeni korisnik)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 6, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PhotoCommentInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/PhotoComment')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function postPhotoComments() {}

    #[OA\Get(
        path: '/comments',
        tags: ['comments'],
        summary: 'Svi komentari, za moderaciju (fotograf i admin)',
        responses: [
            new OA\Response(response: 200, description: 'Komentari, najnoviji prvi', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/PhotoComment'))),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getComments() {}

    #[OA\Get(
        path: '/comments/{id}',
        tags: ['comments'],
        summary: 'Jedan komentar (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/PhotoComment')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getCommentsById() {}

    #[OA\Put(
        path: '/comments/{id}',
        tags: ['comments'],
        summary: 'Izmijeni svoj komentar (autor ili admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/PhotoCommentInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/PhotoComment')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putCommentsById() {}

    #[OA\Delete(
        path: '/comments/{id}',
        tags: ['comments'],
        summary: 'Obriši komentar (autor, fotograf ili admin)',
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
    public function deleteCommentsById() {}
}
