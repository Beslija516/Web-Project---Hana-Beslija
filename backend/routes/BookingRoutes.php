<?php

Flight::route('GET /bookings/busy-days', function () {
    Flight::json(Flight::bookingService()->getBusyDays());
});

Flight::group('', function () {
    Flight::route('GET /bookings', function () {
        $status = Flight::request()->query['status'] ?? null;
        Flight::json(Flight::bookingService()->getAllFor(Flight::get('user'), $status));
    });

    Flight::route('GET /bookings/@id:[0-9]+', function ($id) {
        Flight::json(Flight::bookingService()->getByIdFor((int) $id, Flight::get('user')));
    });

    Flight::route('POST /bookings', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::bookingService()->create($data, Flight::get('user')), 201);
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));

    Flight::route('PUT /bookings/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::bookingService()->update((int) $id, $data, Flight::get('user')));
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));

    Flight::route('PATCH /bookings/@id:[0-9]+/status', function ($id) {
        $status = Flight::request()->data->status;
        Flight::json(Flight::bookingService()->changeStatus((int) $id, $status));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('POST /bookings/@id:[0-9]+/email', function ($id) {
        Flight::json(Flight::bookingService()->sendStatusEmail((int) $id));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('DELETE /bookings/@id:[0-9]+', function ($id) {
        Flight::bookingService()->deleteFor((int) $id, Flight::get('user'));
        Flight::json(['message' => 'Zahtjev obrisan']);
    })->addMiddleware(new RoleMiddleware([Roles::CLIENT, Roles::ADMIN]));
}, [new AuthMiddleware()]);
