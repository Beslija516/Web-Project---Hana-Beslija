<?php
require __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/services/ThemeService.php';
require_once __DIR__ . '/services/PricingListService.php';
require_once __DIR__ . '/services/AnnouncementService.php';
require_once __DIR__ . '/services/PhotoService.php';
require_once __DIR__ . '/services/ReviewService.php';

Flight::register('themeService', 'ThemeService');
Flight::register('pricingListService', 'PricingListService');
Flight::register('announcementService', 'AnnouncementService');
Flight::register('photoService', 'PhotoService');
Flight::register('reviewService', 'ReviewService');

require_once __DIR__ . '/routes/ThemeRoutes.php';
require_once __DIR__ . '/routes/PricingListRoutes.php';
require_once __DIR__ . '/routes/AnnouncementRoutes.php';
require_once __DIR__ . '/routes/PhotoRoutes.php';
require_once __DIR__ . '/routes/ReviewRoutes.php';

Flight::map('error', function (Throwable $e) {
    if ($e instanceof InvalidArgumentException || $e instanceof DomainException) {
        Flight::json(['error' => $e->getMessage()], 400);
        return;
    }
    error_log($e->getMessage());
    Flight::json(['error' => 'Greška na serveru. Pokušajte ponovo.'], 500);
});

Flight::map('notFound', function () {
    Flight::json(['error' => 'Ruta ne postoji'], 404);
});

Flight::start();
