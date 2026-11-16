<?php

Flight::route('GET /pricing-list', function () {
    Flight::json(Flight::pricingListService()->getAll());
});

Flight::route('GET /pricing-list/@id:[0-9]+', function ($id) {
    $item = Flight::pricingListService()->getById((int) $id);
    if ($item === null) {
        Flight::json(['error' => 'Paket nije pronađen'], 404);
        return;
    }
    Flight::json($item);
});

Flight::route('POST /pricing-list', function () {
    $data = Flight::request()->data->getData();
    Flight::json(Flight::pricingListService()->create($data), 201);
});

Flight::route('PUT /pricing-list/@id:[0-9]+', function ($id) {
    $data = Flight::request()->data->getData();
    $updated = Flight::pricingListService()->update((int) $id, $data);
    if ($updated === null) {
        Flight::json(['error' => 'Paket nije pronađen'], 404);
        return;
    }
    Flight::json($updated);
});

Flight::route('DELETE /pricing-list/@id:[0-9]+', function ($id) {
    if (!Flight::pricingListService()->delete((int) $id)) {
        Flight::json(['error' => 'Paket nije pronađen'], 404);
        return;
    }
    Flight::json(['message' => 'Paket obrisan']);
});
