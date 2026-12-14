<?php

Flight::route('GET /pricing-list', function () {
    Flight::json(Flight::pricingListService()->getAll());
});

Flight::route('GET /pricing-list/@id:[0-9]+', function ($id) {
    Flight::json(Flight::pricingListService()->getById((int) $id));
});

Flight::group('', function () {
    Flight::route('POST /pricing-list', function () {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::pricingListService()->create($data), 201);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('PUT /pricing-list/@id:[0-9]+', function ($id) {
        $data = Flight::request()->data->getData();
        Flight::json(Flight::pricingListService()->update((int) $id, $data));
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));

    Flight::route('DELETE /pricing-list/@id:[0-9]+', function ($id) {
        Flight::pricingListService()->delete((int) $id);
        Flight::json(['message' => 'Paket obrisan']);
    })->addMiddleware(new RoleMiddleware(Roles::STAFF));
}, [new AuthMiddleware()]);
