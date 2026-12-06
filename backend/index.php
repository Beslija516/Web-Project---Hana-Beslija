<?php
ini_set('display_errors', '0');
error_reporting(E_ALL);

require __DIR__ . '/vendor/autoload.php';

if (!file_exists(__DIR__ . '/config/config.php')) {
    http_response_code(500);
    header('Content-Type: application/json');
    exit(json_encode(['error' => 'Missing backend/config/config.php']));
}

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
require_once __DIR__ . '/services/AboutService.php';
require_once __DIR__ . '/services/PhotoCommentService.php';
require_once __DIR__ . '/services/LogService.php';

require_once __DIR__ . '/middleware/SecurityHeadersMiddleware.php';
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
Flight::register('aboutService', 'AboutService');
Flight::register('photoCommentService', 'PhotoCommentService');
Flight::register('logService', 'LogService');

$securityHeaders = new SecurityHeadersMiddleware();
$requestLogger = new RequestLogMiddleware();
Flight::before('start', function () use ($securityHeaders, $requestLogger) {
    $securityHeaders->before();
    $requestLogger->before();
});

$errorHandler = new ErrorMiddleware();
Flight::map('error', [$errorHandler, 'handle']);
Flight::map('notFound', [$errorHandler, 'notFound']);

Flight::route('GET /', function () {
    Flight::json(['app' => 'Emir Sijerčić Photography API', 'docs' => 'public/v1/docs/']);
});

require_once __DIR__ . '/routes/AuthRoutes.php';
require_once __DIR__ . '/routes/ThemeRoutes.php';
require_once __DIR__ . '/routes/PricingListRoutes.php';
require_once __DIR__ . '/routes/AnnouncementRoutes.php';
require_once __DIR__ . '/routes/PhotoRoutes.php';
require_once __DIR__ . '/routes/PhotoCommentRoutes.php';
require_once __DIR__ . '/routes/ReviewRoutes.php';
require_once __DIR__ . '/routes/UserRoutes.php';
require_once __DIR__ . '/routes/BookingRoutes.php';
require_once __DIR__ . '/routes/AboutRoutes.php';
require_once __DIR__ . '/routes/LogRoutes.php';

Flight::start();
