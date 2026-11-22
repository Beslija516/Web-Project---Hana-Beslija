<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/utils/exceptions.php';
require_once __DIR__ . '/utils/Roles.php';

require_once __DIR__ . '/services/ThemeService.php';
require_once __DIR__ . '/services/PricingListService.php';
require_once __DIR__ . '/services/AnnouncementService.php';
require_once __DIR__ . '/services/PhotoService.php';
require_once __DIR__ . '/services/ReviewService.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/BookingService.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/LogService.php';

require_once __DIR__ . '/middleware/AuthMiddleware.php';
require_once __DIR__ . '/middleware/RoleMiddleware.php';
require_once __DIR__ . '/middleware/RequestLogMiddleware.php';
require_once __DIR__ . '/middleware/ErrorMiddleware.php';

Flight::register('themeService', 'ThemeService');
Flight::register('pricingListService', 'PricingListService');
Flight::register('announcementService', 'AnnouncementService');
Flight::register('photoService', 'PhotoService');
Flight::register('reviewService', 'ReviewService');
Flight::register('userService', 'UserService');
Flight::register('bookingService', 'BookingService');
Flight::register('authService', 'AuthService');
Flight::register('logService', 'LogService');

$requestLogger = new RequestLogMiddleware();
Flight::before('start', function () use ($requestLogger) {
    $requestLogger->before();
});

$errorHandler = new ErrorMiddleware();
Flight::map('error', [$errorHandler, 'handle']);
Flight::map('notFound', [$errorHandler, 'notFound']);

require_once __DIR__ . '/routes/AuthRoutes.php';
require_once __DIR__ . '/routes/ThemeRoutes.php';
require_once __DIR__ . '/routes/PricingListRoutes.php';
require_once __DIR__ . '/routes/AnnouncementRoutes.php';
require_once __DIR__ . '/routes/PhotoRoutes.php';
require_once __DIR__ . '/routes/ReviewRoutes.php';
require_once __DIR__ . '/routes/UserRoutes.php';
require_once __DIR__ . '/routes/BookingRoutes.php';
require_once __DIR__ . '/routes/LogRoutes.php';

Flight::start();
