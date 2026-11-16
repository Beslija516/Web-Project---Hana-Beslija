<?php

Flight::route('GET /reviews', function () {
    $status = Flight::request()->query['status'] ?? null;
    $service = Flight::reviewService();
    Flight::json($status !== null ? $service->getByStatus($status) : $service->getAll());
});

Flight::route('GET /reviews/average', function () {
    Flight::json(Flight::reviewService()->getAverageRating());
});

Flight::route('GET /reviews/@id:[0-9]+', function ($id) {
    $review = Flight::reviewService()->getById((int) $id);
    if ($review === null) {
        Flight::json(['error' => 'Recenzija nije pronađena'], 404);
        return;
    }
    Flight::json($review);
});

Flight::route('POST /reviews', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::reviewService()->create($data), 201);
});

Flight::route('PUT /reviews/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::reviewService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Recenzija nije pronađena'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('PATCH /reviews/@id:[0-9]+/status', function ($id) {
    $status = Flight::request()->data->status ?? '';
    $updated = Flight::reviewService()->changeStatus((int) $id, (string) $status);
    if ($updated === null) {
        Flight::json(['error' => 'Recenzija nije pronađena'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /reviews/@id:[0-9]+', function ($id) {
    if (!Flight::reviewService()->delete((int) $id)) {
        Flight::json(['error' => 'Recenzija nije pronađena'], 404);
        return;
    }
    Flight::json(['message' => 'Recenzija obrisana']);
});
