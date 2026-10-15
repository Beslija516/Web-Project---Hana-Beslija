# this is the context file for the AI with all the nessesary information about the aplication. Stack information and architecture/folder structure rules are taken directly from the projects requirements file posted on LMS.

# PROJECT DESXRIPTION

# This is a single page web application for photographer Emir Sijercic. it will include a portfolio, galleries, availability calender, booking requests, and announcments. its a university course project. keep the project simple and straight forward

# Stack:

-Frontend: plain html, css, javascript and bootstrap 5. spa hash routing. AJAX for all data.
-Backend: pure php with the flightphp framework. PDO with prepared statements for the database.
-Database: mysql
-Auth: JWT
-API docs: openapi / swagger
-External API: mailtrap for emails

# Architecture rules:

-backend and frontend code never get mixed. backend only returns JSON, frontend is just html, css and js.
-the backend has 3 layers: routes, then services, then dao. routes only handle the http stuff. services have the business logic and validation and are the only ones allowed to call a dao. dao is the only layer that talks to the database. all daos extend a BaseDao.
-middleware has to be reusable and registered in flightphp, never copy pasted into routes. we need authentication (401 if the token is missing, wrong or expired), authorization by role (403), request logging and error handling.
-views in the frontend have no AJAX calls inside them. only the frontend service files talk to the api.
-never hardcode secrets. db password, jwt secret and api keys go in backend/config/config.php which is not committed. config.example.php has to stay up to date with it.
-never show stack traces, sql queries or file paths in api responses.
-info log and error log go in backend/logs/info.log and backend/logs/error.log

# Folder structure:

-backend: routes, services, dao, middleware, config, logs
-frontend: css, js, views, assets and index.html
-database: the .sql file with schema and sample data
-docs: AI_LOG.md and the erd image

# Naming:

-php classes are PascalCase and end with their layer, like BookingDao and BookingService. file name is the same as the class name.
-database tables are snake_case and plural, like bookings. columns are snake_case too.
-api routes are lowercase and plural, like /bookings and /photos/{id}
-js and view files are lowercase with dashes, like booking-form.html

# Roles:

admin, photographer and client

# Git:

One branch per milestone (milestone1 to milestone5). never merge a milestone branch into main.

# Rules for the AI:

-dont add libraries or frameworks without asking first
-dont write a ton of code i didnt ask for
-dont change the architecture above unless I say so
-explain what you wrote in simple words, I have to be able to explain all of it at the defense
