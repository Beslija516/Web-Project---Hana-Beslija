<?php

Flight::route('POST /auth/register', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->register($data), 201);
});

Flight::route('POST /auth/login', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->login($data));
});

Flight::group('', function () {
    Flight::route('GET /auth/me', function () {
        Flight::json(Flight::authService()->getProfile((int) Flight::get('user')['id']));
    });

    Flight::route('PUT /auth/password', function () {
        $data = Flight::request()->data->getData();
        Flight::authService()->changePassword((int) Flight::get('user')['id'], $data);
        Flight::json(['message' => 'Lozinka promijenjena']);
    });
}, [new AuthMiddleware()]);
