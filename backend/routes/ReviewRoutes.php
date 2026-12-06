<?php

Flight::route('GET /reviews', function () {
    Flight::json(Flight::reviewService()->getApproved());
});

Flight::route('GET /reviews/summary', function () {
    Flight::json(Flight::reviewService()->getSummary());
});

Flight::group('', function () {
    Flight::route('GET /reviews/all', function () {
        Flight::json(Flight::reviewService()->getAll());
    })->addMiddleware(new RoleMiddleware([Roles::ADMIN]));

    Flight::route('GET /reviews/mine', function () {
        Flight::json(Flight::reviewService()->getMine(Flight::get('user')));
    });

    Flight::route('GET /reviews/@id:[0-9]+', function ($id) {
        Flight::json(Flight::reviewService()->getByIdFor((int) $id, Flight::get('user')));
    });

    Flight::route('POST /reviews', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::reviewService()->create($data, Flight::get('user')), 201);
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));

    Flight::route('PUT /reviews/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::reviewService()->update((int) $id, $data, Flight::get('user')));
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));

    Flight::route('PATCH /reviews/@id:[0-9]+/status', function ($id) {
        $status = Flight::request()->data->status;
        Flight::json(Flight::reviewService()->changeStatus((int) $id, $status));
    })->addMiddleware(new RoleMiddleware([Roles::ADMIN]));

    Flight::route('DELETE /reviews/@id:[0-9]+', function ($id) {
        Flight::reviewService()->deleteFor((int) $id, Flight::get('user'));
        Flight::json(['message' => 'Recenzija obrisana']);
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));
}, [new AuthMiddleware()]);
