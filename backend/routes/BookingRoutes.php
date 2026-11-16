<?php

Flight::route('GET /bookings', function () {
    $status = Flight::request()->query['status'] ?? null;
    $service = Flight::bookingService();
    Flight::json($status !== null ? $service->getByStatus($status) : $service->getAll());
});

Flight::route('GET /bookings/@id:[0-9]+', function ($id) {
    $booking = Flight::bookingService()->getById((int) $id);
    if ($booking === null) {
        Flight::json(['error' => 'Zahtjev nije pronađen'], 404);
        return;
    }
    Flight::json($booking);
});

Flight::route('POST /bookings', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::bookingService()->create($data), 201);
});

Flight::route('PUT /bookings/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::bookingService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Zahtjev nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('PATCH /bookings/@id:[0-9]+/status', function ($id) {
    $status = Flight::request()->data->status ?? '';
    $updated = Flight::bookingService()->changeStatus((int) $id, (string) $status);
    if ($updated === null) {
        Flight::json(['error' => 'Zahtjev nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /bookings/@id:[0-9]+', function ($id) {
    if (!Flight::bookingService()->delete((int) $id)) {
        Flight::json(['error' => 'Zahtjev nije pronađen'], 404);
        return;
    }
    Flight::json(['message' => 'Zahtjev obrisan']);
});

Flight::route('POST /bookings/@id:[0-9]+/email', function ($id) {
    $result = Flight::bookingService()->sendStatusEmail((int) $id);
    if ($result === null) {
        Flight::json(['error' => 'Zahtjev nije pronađen'], 404);
        return;
    }
    Flight::json($result);
});
