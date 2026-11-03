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
-External API: mailtrap for emails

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

# Database rules:

-the schema and sample data are in database/emir_photography.sql. if a table or column changes, update the sql file, the readme and the erd too.
-config.php is the Config class from the course reading. config.example.php is the same class with empty values.
-BaseDao stays the same as in the reading: one PDO connection and getAll, getById, insert, update, delete. a child dao only adds the queries special for its table.
-every value goes through a placeholder (:id, :email). never put a value straight into the sql.
-a booking belongs to a logged in user, so the clients name, email and phone come from the users table and are not saved again in bookings.

# Service rules:

-one service per entity. all services extend a BaseService.
-services never trust the request. they build a new array with only the fields they allow and pass that to the dao. id, role, status and password are set by the server.
-wrong data throws InvalidArgumentException, a broken rule (like a booked day) throws DomainException, something that doesnt exist returns null.
-numbers and allowed values for rules go in constants, like MAX_FEATURED = 4 or the list of statuses.
-update first checks that the row exists, then updates, then returns the fresh row.
-passwords are hashed with password_hash and the password hash is never returned by the api.
-no sql, no Flight::, no status codes and no echo inside a service.

# Route rules:

-one route file per entity. a route reads the input, calls one service method and answers with Flight::json and the right status code.
-urls are plural nouns with no verbs. filters go in the query string, like /bookings?status=pending.
-GET 200, POST 201, PUT and PATCH 200 with the updated row, DELETE 200 with a message. null from the service is 404.
-PUT changes the whole object, PATCH changes one field, like /bookings/@id/status.
-errors are handled in one place in index.php: exceptions from a service become 400 with the message, everything else becomes 500 with a general message and the real error goes to the log.

# Swagger rules:

-the docs are in backend/public/v1/docs: index.html shows them, swagger.php generates them, doc_setup.php has the schemas and paths has one file per route file.
-every endpoint is documented with all the responses it can give, not only the happy path.
-swagger writes {id}, flight writes @id. its the same url.
-when a route changes, its paths file changes in the same commit.

# Folder structure:

-backend: routes, services, dao, middleware, config, logs, public/v1/docs (swagger), index.php, .htaccess
-frontend: css, js, views, assets and index.html
-database: the .sql file with schema and sample data
-docs: AI_LOG.md and the erd image

# Naming:

-php classes are PascalCase and end with their layer, like BookingDao and BookingService. file name is the same as the class name.
-route and swagger files are named after the entity, like BookingRoutes.php and BookingPaths.php.
-database tables are snake_case and plural, like bookings. columns are snake_case too. foreign keys end with \_id, like user_id.
-api routes are lowercase and plural, like /bookings and /photos/{id}
-js and view files are lowercase with dashes, like booking-form.html
-form fields have the same names as the database columns.
-error messages from the api are in bosnian.

# Roles:

admin, photographer and client. new accounts are always client, the admin is only set in the database.

# Git:

One branch per milestone (milestone1 to milestone5). never merge a milestone branch into main.

# Rules for the AI:

-dont add libraries or frameworks without asking first
-dont write a ton of code i didnt ask for
-dont change the architecture above unless I say so
-stay close to the code from the course readings so i can defend it
-test the code before giving it to me and tell me what couldnt be tested
-explain what you wrote in simple words, I have to be able to explain all of it at the defense
