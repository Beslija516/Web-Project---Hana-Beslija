<?php

Flight::route('GET /announcements', function () {
    $active = Flight::request()->query['active'] ?? null;
    $service = Flight::announcementService();
    Flight::json($active === '1' ? $service->getActive() : $service->getAll());
});

Flight::route('GET /announcements/@id:[0-9]+', function ($id) {
    $announcement = Flight::announcementService()->getById((int) $id);
    if ($announcement === null) {
        Flight::json(['error' => 'Najava nije pronađena'], 404);
        return;
    }
    Flight::json($announcement);
});

Flight::route('POST /announcements', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::announcementService()->create($data), 201);
});

Flight::route('PUT /announcements/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::announcementService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Najava nije pronađena'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /announcements/@id:[0-9]+', function ($id) {
    if (!Flight::announcementService()->delete((int) $id)) {
        Flight::json(['error' => 'Najava nije pronađena'], 404);
        return;
    }
    Flight::json(['message' => 'Najava obrisana']);
});
