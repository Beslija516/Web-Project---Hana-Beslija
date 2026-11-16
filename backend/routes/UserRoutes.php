<?php

Flight::route('GET /users', function () {
    $role = Flight::request()->query['role'] ?? null;
    $service = Flight::userService();
    Flight::json($role !== null ? $service->getByRole($role) : $service->getAll());
});

Flight::route('GET /users/@id:[0-9]+', function ($id) {
    $user = Flight::userService()->getById((int) $id);
    if ($user === null) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json($user);
});

Flight::route('GET /users/@id:[0-9]+/bookings', function ($id) {
    if (Flight::userService()->getById((int) $id) === null) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json(Flight::bookingService()->getByUser((int) $id));
});

Flight::route('POST /users', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::userService()->create($data), 201);
});

Flight::route('PUT /users/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::userService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('PATCH /users/@id:[0-9]+/status', function ($id) {
    $status = Flight::request()->data->status ?? '';
    $updated = Flight::userService()->changeStatus((int) $id, (string) $status);
    if ($updated === null) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('PATCH /users/@id:[0-9]+/role', function ($id) {
    $role = Flight::request()->data->role ?? '';
    $updated = Flight::userService()->changeRole((int) $id, (string) $role);
    if ($updated === null) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /users/@id:[0-9]+', function ($id) {
    if (!Flight::userService()->delete((int) $id)) {
        Flight::json(['error' => 'Korisnik nije pronađen'], 404);
        return;
    }
    Flight::json(['message' => 'Korisnik obrisan']);
});
