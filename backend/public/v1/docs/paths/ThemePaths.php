<?php

use OpenApi\Attributes as OA;

class ThemePaths
{
    #[OA\Get(
        path: '/themes',
        tags: ['themes'],
        summary: 'Sve teme',
        responses: [
            new OA\Response(response: 200, description: 'Sve teme, sortirane po nazivu', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Theme')))
        ]
    )]
    public function getThemes() {}

    #[OA\Get(
        path: '/themes/{id}',
        tags: ['themes'],
        summary: 'Jedna tema',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 404, description: 'Tema nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getThemesById() {}

    #[OA\Post(
        path: '/themes',
        tags: ['themes'],
        summary: 'Nova tema',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ThemeInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postThemes() {}

    #[OA\Put(
        path: '/themes/{id}',
        tags: ['themes'],
        summary: 'Izmijeni temu',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/ThemeInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Theme')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili slug već postoji', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Tema nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putThemesById() {}

    #[OA\Delete(
        path: '/themes/{id}',
        tags: ['themes'],
        summary: 'Obriši temu',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 400, description: 'Tema ima fotografije', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Tema nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deleteThemesById() {}
}
