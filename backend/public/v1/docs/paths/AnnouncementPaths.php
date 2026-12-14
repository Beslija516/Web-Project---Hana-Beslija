<?php

use OpenApi\Attributes as OA;

class AnnouncementPaths
{
    #[OA\Get(
        path: '/announcements',
        tags: ['announcements'],
        summary: 'Aktivne najave (početna stranica)',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Aktivne najave', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement')))
        ]
    )]
    public function getAnnouncements() {}

    #[OA\Get(
        path: '/announcements/all',
        tags: ['announcements'],
        summary: 'Sve najave, i neaktivne (fotograf i admin)',
        responses: [
            new OA\Response(response: 200, description: 'Sve najave', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement'))),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getAnnouncementsAll() {}

    #[OA\Get(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Jedna najava (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getAnnouncementsById() {}

    #[OA\Post(
        path: '/announcements',
        tags: ['announcements'],
        summary: 'Nova najava, autor iz tokena (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementInput')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postAnnouncements() {}

    #[OA\Put(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Izmijeni najavu (fotograf i admin)',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden'),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function putAnnouncementsById() {}

    #[OA\Delete(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Obriši najavu (fotograf i admin)',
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
    public function deleteAnnouncementsById() {}
}
