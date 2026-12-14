<?php

Flight::route('GET /themes', function () {
    Flight::json(Flight::themeService()->getAll());
});

Flight::route('GET /themes/@id:[0-9]+', function ($id) {
    Flight::json(Flight::themeService()->getById((int) $id));
});

Flight::group('', function () {
    Flight::route('POST /themes', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::themeService()->create($data), 201);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('PUT /themes/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::themeService()->update((int) $id, $data));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('DELETE /themes/@id:[0-9]+', function ($id) {
        Flight::themeService()->delete((int) $id);
        Flight::json(['message' => 'Tema obrisana']);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));
}, [new AuthMiddleware()]);
