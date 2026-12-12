<?php

use OpenApi\Attributes as OA;

class LogPaths
{
    #[OA\Get(
        path: '/log-entries',
        tags: ['logs'],
        summary: 'Zadnjih 200 linija info ili error loga (admin)',
        parameters: [
            new OA\Parameter(name: 'file', in: 'query', required: false, example: 'info', schema: new OA\Schema(type: 'string', enum: ['info', 'error']))
        ],
        responses: [
            new OA\Response(response: 200, description: 'Linije loga, najnovije prve', content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/LogEntry'))),
            new OA\Response(response: 400, ref: '#/components/responses/BadRequest'),
            new OA\Response(response: 401, ref: '#/components/responses/Unauthorized'),
            new OA\Response(response: 403, ref: '#/components/responses/Forbidden')
        ]
    )]
    public function getLogs() {}
}
