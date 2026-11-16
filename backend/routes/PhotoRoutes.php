<?php

Flight::route('GET /photos', function () {
    $theme = Flight::request()->query['theme'] ?? null;
    $featured = Flight::request()->query['featured'] ?? null;
    $service = Flight::photoService();

    if ($featured === '1') {
        Flight::json($service->getFeatured());
        return;
    }
    if ($theme !== null) {
        $photos = $service->getByThemeSlug($theme);
        if ($photos === null) {
            Flight::json(['error' => 'Tema nije pronađena'], 404);
            return;
        }
        Flight::json($photos);
        return;
    }
    Flight::json($service->getAll());
});

Flight::route('GET /photos/@id:[0-9]+', function ($id) {
    $photo = Flight::photoService()->getById((int) $id);
    if ($photo === null) {
        Flight::json(['error' => 'Fotografija nije pronađena'], 404);
        return;
    }
    Flight::json($photo);
});

Flight::route('POST /photos', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::photoService()->create($data), 201);
});

Flight::route('PUT /photos/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::photoService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Fotografija nije pronađena'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /photos/@id:[0-9]+', function ($id) {
    if (!Flight::photoService()->delete((int) $id)) {
        Flight::json(['error' => 'Fotografija nije pronađena'], 404);
        return;
    }
    Flight::json(['message' => 'Fotografija obrisana']);
});
