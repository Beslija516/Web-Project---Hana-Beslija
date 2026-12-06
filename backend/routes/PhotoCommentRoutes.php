<?php

Flight::route('GET /photos/@id:[0-9]+/comments', function ($id) {
    Flight::json(Flight::photoCommentService()->getByPhoto((int) $id));
});

Flight::group('', function () {
    Flight::route('GET /comments', function () {
        Flight::json(Flight::photoCommentService()->getAll());
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('GET /comments/@id:[0-9]+', function ($id) {
        Flight::json(Flight::photoCommentService()->getById((int) $id));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('POST /photos/@id:[0-9]+/comments', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::photoCommentService()->create((int) $id, $data, Flight::get('user')), 201);
    });

    Flight::route('PUT /comments/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::photoCommentService()->update((int) $id, $data, Flight::get('user')));
    });

    Flight::route('DELETE /comments/@id:[0-9]+', function ($id) {
        Flight::photoCommentService()->deleteFor((int) $id, Flight::get('user'));
        Flight::json(['message' => 'Komentar obrisan']);
    });
}, [new AuthMiddleware()]);
