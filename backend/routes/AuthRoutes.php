<?php

Flight::route('POST /auth/register', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->register($data, Flight::request()->ip), 201);
});

Flight::route('POST /auth/login', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->login($data, Flight::request()->ip));
});

Flight::route('POST /auth/forgot-password', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->forgotPassword($data));
});

Flight::route('POST /auth/reset-password', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::authService()->resetPassword($data));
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
