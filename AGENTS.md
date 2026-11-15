# this is the context file for the AI with all the nessesary information about the aplication. Stack information and architecture/folder structure rules are taken directly from the projects requirements file posted on LMS.

# PROJECT DESXRIPTION

# This is a single page web application for photographer Emir Sijercic. it will include a portfolio, galleries, availability calender, booking requests, and announcments. its a university course project. keep the project simple and straight forward

# Stack:

-Frontend: plain html, css, javascript and bootstrap 5. spa hash routing. AJAX for all data.
-Backend: pure php with the flightphp framework. PDO with prepared statements for the database.
-Libraries: installed with composer (flightphp, swagger-php). the vendor folder is never committed.
-Database: mysql (XAMPP locally)
-Auth: JWT
-API docs: openapi / swagger
-External API: mailtrap for emails (sandbox, emails land in a test inbox)

# Architecture rules:

-backend and frontend code never get mixed. backend only returns JSON, frontend is just html, css and js.
-the backend has 3 layers: routes, then services, then dao. routes only handle the http stuff. services have the business logic and validation and are the only ones allowed to call a dao. dao is the only layer that talks to the database. all daos extend a BaseDao.
-middleware has to be reusable and registered in flightphp, never copy pasted into routes. we need authentication (401 if the token is missing, wrong or expired), authorization by role (403), request logging and error handling.
-views in the frontend have no AJAX calls inside them. only the frontend service files talk to the api.
-no javascript inside the view files, it all goes in js/pages.js. scripts inside a view dont run when the router puts the page in.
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

# Database rules:

-the schema and sample data are in database/emir_photography.sql. if a table or column changes, update the sql file, the readme and the erd too.
-config.php is the Config class from the course reading. config.example.php is the same class with empty values.
-BaseDao stays the same as in the reading: one PDO connection and getAll, getById, insert, update, delete. a child dao only adds the queries special for its table.
-every value goes through a placeholder (:id, :email). never put a value straight into the sql.
-a booking belongs to a logged in user, so the clients name, email and phone come from the users table and are not saved again in bookings.

# Service rules:

-one service per entity. all entity services extend a BaseService. MailtrapService is the only one without a dao.
-services never trust the request. they build a new array with only the fields they allow and pass that to the dao. id, role, status and password are set by the server.
-wrong data throws InvalidArgumentException, a broken rule (like a booked day) throws DomainException, something that doesnt exist returns null.
-numbers and allowed values for rules go in constants, like MAX_FEATURED = 4 or the list of statuses.
-update first checks that the row exists, then updates, then returns the fresh row.
-passwords are hashed with password_hash and the password hash is never returned by the api.
-no sql, no Flight::, no status codes and no echo inside a service.

# API docs rules:

-the api is documented with swagger-php attributes (#[OA\...]), not comments. the docs are in backend/public/v1/docs: doc_setup.php has the info, the server and the reusable schemas, swagger.php generates the json, index.html shows swagger ui.
-one paths file per route file (ThemeRoutes.php has ThemePaths.php), one empty method per endpoint.
-paths use {id}, not @id, with a matching OA\Parameter.
-every response the route can give is documented, not only the happy path: 200/201, 400, 404 and 503 where the external api is used. errors use the Error schema.
-input and output are separate schemas (ThemeInput and Theme). the client never sends id, status or created_at.
-the server url is computed from the request in swagger.php, never hardcoded.
-when a route changes, its paths file changes in the same commit. after a change, open swagger ui and try the endpoint.

# Route rules:

-one route file per entity. a route reads the input, calls one service method and answers with Flight::json and the right status code.
-urls are plural nouns with no verbs. filters go in the query string, like /bookings?status=pending.
-GET 200, POST 201, PUT and PATCH 200 with the updated row, DELETE 200 with a message. null from the service is 404.
-PUT changes the whole object, PATCH changes one field, like /bookings/@id/status.
-errors are handled in one place, the Flight::map('error') handler in index.php. it uses Flight::jsonHalt, not Flight::json, because in our flight version the answer from Flight::json is never sent after an exception. InvalidArgumentException and DomainException become 400, ExternalServiceException becomes 503, everything else becomes 500 with a general message.
-test every route with correct data, wrong data and an id that doesnt exist, and check the status code, not only the body.
