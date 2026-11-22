<?php

Flight::route('GET /announcements', function () {
    Flight::json(Flight::announcementService()->getActive());
});

Flight::group('', function () {
    Flight::route('GET /announcements/all', function () {
        Flight::json(Flight::announcementService()->getAll());
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('GET /announcements/@id:[0-9]+', function ($id) {
        Flight::json(Flight::announcementService()->getById((int) $id));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('POST /announcements', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::announcementService()->create($data, Flight::get('user')), 201);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('PUT /announcements/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::announcementService()->update((int) $id, $data));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('DELETE /announcements/@id:[0-9]+', function ($id) {
        Flight::announcementService()->delete((int) $id);
        Flight::json(['message' => 'Najava obrisana']);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));
}, [new AuthMiddleware()]);
