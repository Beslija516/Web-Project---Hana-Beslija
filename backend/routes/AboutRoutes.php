<?php

Flight::route('GET /about', function () {
    Flight::json(Flight::aboutService()->get());
});

Flight::group('', function () {
    Flight::route('PUT /about', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::aboutService()->update($data));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('POST /about/photo', function () {
        $file = Flight::request()->files['photo'] ?? null;
        Flight::json(Flight::aboutService()->uploadPhoto($file));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));
}, [new AuthMiddleware()]);
