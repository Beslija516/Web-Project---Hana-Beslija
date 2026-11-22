<?php

Flight::group('', function () {
    Flight::route('GET /logs', function () {
        $file = (string) (Flight::request()->query['file'] ?? 'info');
        Flight::json(Flight::logService()->getLatest($file));
    })->addMiddleware(new RoleMiddleware([Roles::ADMIN]));
}, [new AuthMiddleware()]);
