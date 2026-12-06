<?php

use OpenApi\Attributes as OA;

class ThemePaths
{
    #[OA\Get(
        path: '/themes',
        tags: ['themes'],
        summary: 'Svi zapisi (themes)',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Lista', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Theme')))
        ]
    )]
    public function getThemes() {}

    #[OA\Get(
        path: '/themes/{id}',
        tags: ['themes'],
        summary: 'Jedan zapis',
        security: [],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getThemesById() {}

    #[OA\Post(
        path: '/themes',
        tags: ['themes'],
        summary: 'Novi zapis (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ThemeInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postThemes() {}

    #[OA\Put(
        path: '/themes/{id}',
        tags: ['themes'],
        summary: 'Izmijeni zapis (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ThemeInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putThemesById() {}

    #[OA\Delete(
        path: '/themes/{id}',
        tags: ['themes'],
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
    public function deleteThemesById() {}
}
