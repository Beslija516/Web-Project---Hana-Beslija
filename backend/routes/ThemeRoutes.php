<?php

Flight::route('GET /themes', function () {
    Flight::json(Flight::themeService()->getAll());
});

Flight::route('GET /themes/@id:[0-9]+', function ($id) {
    $theme = Flight::themeService()->getById((int) $id);
    if ($theme === null) {
        Flight::json(['error' => 'Tema nije pronađena'], 404);
        return;
    }
    Flight::json($theme);
});

Flight::route('POST /themes', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::themeService()->create($data), 201);
});

Flight::route('PUT /themes/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::themeService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Tema nije pronađena'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /themes/@id:[0-9]+', function ($id) {
    if (!Flight::themeService()->delete((int) $id)) {
        Flight::json(['error' => 'Tema nije pronađena'], 404);
        return;
    }
    Flight::json(['message' => 'Tema obrisana']);
});
