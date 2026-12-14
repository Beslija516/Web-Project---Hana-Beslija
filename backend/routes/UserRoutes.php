<?php

Flight::group('', function () {
    Flight::route('GET /users', function () {
        $role = Flight::request()->query['role'] ?? null;
        Flight::json(Flight::userService()->getAllFor(Flight::get('user'), $role));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('POST /users', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::userService()->createByAdmin($data), 201);
    })->addMiddleware(new RoleMiddleware([Roles::ADMIN]));

    Flight::route('GET /users/@id:[0-9]+', function ($id) {
        Flight::json(Flight::userService()->getByIdFor((int) $id, Flight::get('user')));
    });

    Flight::route('PUT /users/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::userService()->update((int) $id, $data, Flight::get('user')));
    });

    Flight::route('POST /users/@id:[0-9]+/avatar', function ($id) {
        $file = Flight::request()->files['avatar'] ?? null;
        Flight::json(Flight::userService()->uploadAvatar((int) $id, $file, Flight::get('user')));
    });

    Flight::route('PATCH /users/@id:[0-9]+/status', function ($id) {
        $status = Flight::request()->data->status;
        Flight::json(Flight::userService()->changeStatus((int) $id, $status, Flight::get('user')));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('PATCH /users/@id:[0-9]+/role', function ($id) {
        $role = Flight::request()->data->role;
        Flight::json(Flight::userService()->changeRole((int) $id, $role));
    })->addMiddleware(new RoleMiddleware([Roles::ADMIN]));

    Flight::route('DELETE /users/@id:[0-9]+', function ($id) {
        Flight::userService()->deleteFor((int) $id, Flight::get('user'));
        Flight::json(['message' => 'Korisnik obrisan']);
    });
}, [new AuthMiddleware()]);
