<?php

Flight::route('GET /photos', function () {
    $theme = Flight::request()->query['theme'] ?? null;
    $featured = Flight::request()->query['featured'] ?? null;
    $service = Flight::photoService();

    if ($featured === '1') {
        Flight::json($service->getFeatured());
    } elseif ($theme !== null) {
        Flight::json($service->getByThemeSlug($theme));
    } else {
        Flight::json($service->getAll());
    }
});

Flight::route('GET /photos/@id:[0-9]+', function ($id) {
    Flight::json(Flight::photoService()->getById((int) $id));
});

Flight::group('', function () {
    Flight::route('POST /photos', function () {
        $data = Flight::request()->data->getData();
        $file = Flight::request()->files['photo'] ?? null;
        Flight::json(Flight::photoService()->create($data, $file), 201);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('PUT /photos/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::photoService()->update((int) $id, $data));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('DELETE /photos/@id:[0-9]+', function ($id) {
        Flight::photoService()->delete((int) $id);
        Flight::json(['message' => 'Fotografija obrisana']);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));
}, [new AuthMiddleware()]);
