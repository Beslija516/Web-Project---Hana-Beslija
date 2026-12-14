<?php

use OpenApi\Attributes as OA;

class AboutPaths
{
    #[OA\Get(
        path: '/about',
        tags: ['about'],
        summary: 'Stranica O Emiru (biografija, godine iskustva, fotografija)',
        security: [],
        responses: [
            new OA\Response(response: 200, description: 'Pronađeno', content: new OA\JsonContent(ref: '#/components/schemas/About')),
            new OA\Response(response: 404, ref: '#/components/responses/NotFound')
        ]
    )]
    public function getAbout() {}

    #[OA\Put(
        path: '/about',
        tags: ['about'],
        summary: 'Izmijeni biografiju i godine iskustva (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\JsonContent(ref: '#/components/schemas/AboutInput')),
        responses: [
            new OA\Response(response: 200, description: 'Izmijenjeno', content: new OA\JsonContent(ref: '#/components/schemas/About')),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function putAbout() {}

    #[OA\Post(
        path: '/about/photo',
        tags: ['about'],
        summary: 'Nova fotografija za stranicu O Emiru (fotograf i admin)',
        requestBody: new OA\RequestBody(required: true, content: new OA\MediaType(mediaType: 'multipart/form-data', schema: new OA\Schema(required: ['photo'], properties: [
            new OA\Property(property: 'photo', type: 'string', format: 'binary', description: 'JPG, PNG ili WEBP, najviše 8 MB')
        ]))),
        responses: [
            new OA\Response(response: 200, description: 'Fotografija sačuvana', content: new OA\JsonContent(ref: '#/components/schemas/About')),
            new OA\Response(response: 400, description: 'Nema fotografije, pogrešan tip ili prevelika', content: new OA\JsonContent(ref: '#/components/schemas/Error')),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function postAboutPhoto() {}
}
