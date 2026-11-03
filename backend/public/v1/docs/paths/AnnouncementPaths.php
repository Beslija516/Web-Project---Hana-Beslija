<?php

use OpenApi\Attributes as OA;

class AnnouncementPaths
{
    #[OA\Get(
        path: '/announcements',
        tags: ['announcements'],
        summary: 'Sve najave',
        parameters: [
            new OA\Parameter(name: 'active', in: 'query', required: false, description: '1 = samo aktivne (za početnu stranicu)', example: '1', schema: new OA\Schema(type: 'string', enum: ['1']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Sve najave s imenom autora', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/Announcement')))
        ]
    )]
    public function getAnnouncements() {}

    #[OA\Get(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Jedna najava',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 404, description: 'Najava nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function getAnnouncementsById() {}

    #[OA\Post(
        path: '/announcements',
        tags: ['announcements'],
        summary: 'Nova najava',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementCreate')),
        responses: [
            new OA\Response(response: 201, description: 'Kreirano', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 400, description: 'Neispravni podaci ili prekršeno pravilo', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function postAnnouncements() {}

    #[OA\Put(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Izmijeni najavu',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/AnnouncementInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/Announcement')),
            new OA\Response(response: 400, description: 'Neispravni podaci', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 404, description: 'Najava nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function putAnnouncementsById() {}

    #[OA\Delete(
        path: '/announcements/{id}',
        tags: ['announcements'],
        summary: 'Obriši najavu',
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, example: 1, schema: new OA\Schema(type: 'integer'))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Obrisano', content: new OA\JsonContent(ref: '#/components/schemas/Message')),
            new OA\Response(response: 404, description: 'Najava nije pronađena', content: new OA\JsonContent(ref: '#/components/schemas/Error'))
        ]
    )]
    public function deleteAnnouncementsById() {}
}
