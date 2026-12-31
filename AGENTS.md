# this is the context file for the AI with all the nessesary information about the aplication. Stack information and architecture/folder structure rules are taken directly from the projects requirements file posted on LMS.

# PROJECT DESXRIPTION

# This is a single page web application for photographer Emir Sijercic. it will include a portfolio, galleries, booking requests, and announcments. its a university course project. keep the project simple and straight forward

# Stack:

-Frontend: plain html, css, javascript and bootstrap 5. spa hash routing. AJAX for all data.
-Backend: pure php with the flightphp framework. PDO with prepared statements for the database.
-Libraries: installed with composer (flightphp, swagger-php). the vendor folder is never committed.
-Database: mysql (XAMPP locally)
-Auth: JWT
-API docs: openapi / swagger
-External API: mailtrap for emails (locally the sandbox, emails land in a test inbox. on the live site real sending, chosen by MAILTRAP_URL in config.php)

# Architecture rules:

-backend and frontend code never get mixed. backend only returns JSON, frontend is just html, css and js.
-the backend has 3 layers: routes, then services, then dao. routes only handle the http stuff. services have the business logic and validation and are the only ones allowed to call a dao. dao is the only layer that talks to the database. all daos extend a BaseDao.
-middleware has to be reusable and registered in flightphp, never copy pasted into routes. we need authentication (401 if the token is missing, wrong or expired), authorization by role (403), request logging and error handling. SecurityHeadersMiddleware also adds security headers (nosniff, X-Frame-Options, CSP, Referrer-Policy, Cache-Control) to every api answer.
-views in the frontend have no AJAX calls inside them. js/rest-client.js is the only file that calls $.ajax. only the services in js/services/<entity>-service.js call RestClient (one function = one request), they know the urls and never touch the page. controllers call the services and never RestClient.
-no javascript inside the view files. every view has its own script in js/controllers/<view>-controller.js with an init(root, param) function that router.js calls. scripts inside a view dont run when the router puts the page in.
-every value that comes from the api goes through Utils.escape() before it is put into html, or is set with textContent. never build html from api data without escaping.
-no inline scripts or onclick attributes, the Content-Security-Policy blocks them.
-no comments in the code files.
-never hardcode secrets. db password, jwt secret and api keys go in backend/config/config.php which is not committed. config.example.php has to stay up to date with it.
-never show stack traces, sql queries or file paths in api responses.
-info log and error log go in backend/logs/info.log and backend/logs/error.log
-frontend and backend are served from the same origin (both through apache, e.g. http://localhost/<project-folder>/frontend/ and /backend/). the frontend calls the api with the relative base url ../backend/, so no CORS is needed. never use php -S or live server for the frontend.

# External API rules:

-external apis are called only from their own service (MailtrapService), never from a route. other services use that service, like BookingService does.
-every call has a timeout. if there is no answer, a wrong status or a wrong answer, the real error goes to the log and the service throws ExternalServiceException, which becomes 503 with a friendly message.
-the app has to keep working when the api is down. a booking is still saved and changed, it just gets email_sent false.
-the mailtrap token and inbox id are in config.php, never in the code.
-the look and text parts of every email to a client (greeting with the first name, contact line, signature) are in utils/EmailTemplate.php. the services only give it the message and the booking details.

# Database rules:

-the schema and starting data are in database/emir_photography.sql. if a table or column changes, update the sql file, the readme and the erd too.
-the sql file has three test accounts (one per role), themes, photos, the price list, the about row and a few sample bookings, reviews and an announcement. never add any other made up data to it.
-config.php is the Config class from the course reading. config.example.php is the same class with empty values.
-BaseDao: one shared PDO connection and getAll, getById, insert, update, delete, plus query/queryUnique/execute helpers. every child dao passes its table and its list of writable columns to the parent constructor, columns that are not in the list are ignored. a child dao only adds the queries special for its table.
-dates and times for comparisons are computed in php and passed as parameters, not with NOW() in sql. the time zone is Europe/Sarajevo, set in backend/index.php, and BaseDao gives the same one to the database.
-every value goes through a placeholder (:id, :email). never put a value straight into the sql.
-a booking belongs to a logged in user, so the clients name, email and phone come from the users table and are not saved again in bookings.

# Service rules:

-one service per entity. all entity services extend a BaseService. MailtrapService is the only one without a dao.
-services never trust the request. they build a new array with only the fields they allow and pass that to the dao. id, role, status and password are set by the server.
-services signal problems with the exceptions from utils/exceptions.php: ValidationException (400), UnauthorizedException (401), ForbiddenException (403), NotFoundException (404), TooManyRequestsException (429), ExternalServiceException (503). validation uses the helpers in utils/Validator.php.
-numbers and allowed values for rules go in constants, like MAX_FEATURED = 4 or the list of statuses.
-a booking has duration_hours. an accepted booking blocks its time plus a 30 minute break (BREAK_MINUTES in BookingService), and times are on the full or half hour from 08:00.
-update first checks that the row exists, then updates, then returns the fresh row.
-passwords are hashed with password_hash and the password hash is never returned by the api.
-no sql, no Flight::, no status codes and no echo inside a service.

# API docs rules:

-the api is documented with swagger-php attributes (#[OA\...]), not comments. the docs are in backend/public/v1/docs: doc_setup.php has the info, the server and the reusable schemas, swagger.php generates the json, index.html shows swagger ui.
-one paths file per route file (ThemeRoutes.php has ThemePaths.php), one empty method per endpoint.
-paths use {id}, not @id, with a matching OA\Parameter.
-protected endpoints use the global bearerAuth security, public ones have security: []. every protected endpoint documents 401 and 403 with the shared responses (#/components/responses/Unauthorized, Forbidden).
-every response the route can give is documented, not only the happy path: 200/201, 400, 404 and 503 where the external api is used. errors use the Error schema.
-input and output are separate schemas (ThemeInput and Theme). the client never sends id, status or created_at.
-the server url is computed from the request in swagger.php, never hardcoded.
-when a route changes, its paths file changes in the same commit. after a change, open swagger ui and try the endpoint.

# Route rules:

-one route file per entity. a route reads the input, calls one service method and answers with Flight::json and the right status code.
-urls are plural nouns with no verbs. filters go in the query string, like /bookings?status=pending.
-a url must never have the same name as a real folder in backend/ (config, dao, services, routes, middleware, utils, logs, vendor). apache serves or blocks the folder before index.php runs, so the route never gets the request. that is why the logs endpoint is /log-entries, not /logs.
-GET 200, POST 201, PUT and PATCH 200 with the updated row, DELETE 200 with a message. null from the service is 404.
-PUT changes the whole object, PATCH changes one field, like /bookings/@id/status.
-errors are handled in one place, ErrorMiddleware registered with Flight::map('error') in index.php. it uses Flight::jsonHalt, not Flight::json, because in our flight version the answer from Flight::json is never sent after an exception. HttpException subclasses keep their status and message, everything else becomes 500 with a general message and the details go to error.log.
-test every route with correct data, wrong data and an id that doesnt exist, and check the status code, not only the body.

# Security and middleware rules (Milestone 4):

-roles are admin, photographer and client (utils/Roles.php). Roles::STAFF = admin and photographer.
-AuthMiddleware is added to every protected route group with Flight::group('', ..., [new AuthMiddleware()]). it verifies the JWT (HS256 only) and loads the user from the database, so bans and role changes work right away. the logged in user is Flight::get('user'), never a user_id or role from the request body.
-role checks use ->addMiddleware(new RoleMiddleware([...])) on the route. ownership checks (only your own booking, review, profile) are business rules and live in the service (checkOwner, checkSelfOrAdmin).
-never copy token or role checks into a route function.
-passwords: password_hash / password_verify only, 8 to 72 characters with a letter and a number. never return password_hash, never log passwords or tokens.
-the JWT secret is at least 32 characters (php-jwt 7 refuses shorter keys) and lives only in config.php.
-file uploads only go through utils/ImageUpload.php: content type checked with finfo and getimagesize, jpg/png/webp, max 8 MB, random file name, stored in frontend/assets/uploads (php is turned off there with .htaccess).
-log lines are written with Logger::info / Logger::error. request log and error log are middleware, not code in the routes.
-no exec, system, eval, unserialize or user supplied urls in the backend.
-frontend: the token is in localStorage and sent only in the Authorization header (no cookies). on 401 the user goes to #login, on 403 a toast shows the message. pages and buttons are hidden by role with data-role and data-auth attributes and by the guards in router.js, but the backend always checks again.
-colors: dark mode is the default in css/style.css, light mode only overrides the variables at the end of the file under [data-bs-theme="light"]. never write a fixed color in a view or controller, use the variables. js/color-mode.js switches the mode.
-photo descriptions are never shown on the page, they are only the alt text for search engines (Utils.photoAlt).
-tables with the class table-cards turn into cards on phones, Utils.labelCells adds the column names. buttons must be visible without scrolling sideways.
-texts on the site are in Emir's first person or without a person, and talk to the visitor with "ti". emails to clients use "vi".
-every form is validated in the browser (html attributes and small checks in Utils.validate) and again in the service.
-entities: users, themes, photos, pricing_list, bookings, reviews, announcements, about (one row), plus the internal tables login_attempts and password_resets. when a table changes, update the sql file, the Lucid ERD ("Emir Photography ERD (Milestone 4, final)") and the README together.
-search texts: the title and description of every public page are in js/router.js (metaTitle, metaDescription) and set with Utils.setHead. the text and price of a service come from the api (theme description, price list), never typed into a view. the photo description is used as the alt text, so describe what is on the photo.
-live site: https://fotografsarajevo.ba (Apache, cPanel). config.php on the server has its own database password, JWT secret and mailtrap token.
-pages: home, about, galleries (lightbox), pricing, booking, reviews, login, register, reset-password, profile, dashboard (photographer + admin), admin (admin only).
