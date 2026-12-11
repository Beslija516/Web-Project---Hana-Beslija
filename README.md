# Web-Project---Hana-Beslija

Web project for the III semester Web Development class

# Emir Sijerčić Photography

A website for Emir Sijerčić, a photographer from Sarajevo (photo.ba / slikanje.ba). Right now his work and prices are scattered and clients have to message him to ask about dates. The goal is one place where people can see his galleries and prices and send a booking request. Emir gets those requests in a dashboard and answers them there.

Emir is a friend of mine, for which I've been wanting to make a web application for close to two years now. It will hopefully stay online for long after this course is finished.

Milestone 1 covered the static frontend, folder structure and the draft ERD. Milestone 2 added the MySQL database (`database/emir_photography.sql`) and the DAO layer (`backend/dao`). Milestone 3 added the services with business rules (`backend/services`), the FlightPHP routes (`backend/routes`), the OpenAPI documentation with Swagger UI (`backend/public/v1/docs`) and the Mailtrap email integration. Milestone 4 adds login with JWT, role-based access, middleware, logging, security hardening and a frontend that is fully connected to the API with AJAX (no static data left).

## What the site does

- **Visitors:** browse galleries by theme, read about Emir, see the price list (Cjenovnik) and the availability calendar, read reviews.
- **Clients:** register, log in, pick a free day in the calendar and send a booking request, edit or cancel it while it is pending, follow its status in the profile, leave one rating with a comment, edit their profile and profile picture, change or reset the password, delete the account.
- **Photographer (Emir):** gets an email for every new request, dashboard with all booking requests (accept, reject, resend the email), upload, edit and delete photos and pick up to 4 for the home page slideshow, manage themes, prices and announcements, edit the "O Emiru" page, ban or unban clients.
- **Admin:** everything the photographer can do, plus all users (add a client or photographer, change role, ban, delete), deleting any booking, review moderation (publish, hide, delete) and the info and error logs.

## Stack

PHP 8.2+ with FlightPHP (REST API) and PDO, MySQL, JWT (firebase/php-jwt) for auth, OpenAPI/Swagger for docs (swagger-php). Frontend is plain HTML, CSS and JS with Bootstrap 5 and jQuery (only for `$.ajax`), built as a single-page app with hash routing. Libraries are installed with Composer.

## Entities

| Entity          | What it is                                                       |
| --------------- | ---------------------------------------------------------------- |
| Users           | Accounts for all three roles                                     |
| Themes          | Gallery categories                                               |
| Photos          | Portfolio images, each belongs to one theme                      |
| Pricing_List    | Packages and rates                                               |
| Bookings        | A client's request for a session, linked to a user and a package |
| Reviews         | Rating and comment from a user                                   |
| Announcements   | Public notices posted by the photographer                        |
| About           | The text, numbers and photo on the "O Emiru" page (one row)      |
| Login_Attempts  | Failed logins, used to block password guessing (M4)              |
| Password_Resets | Hashed one-time tokens for "Zaboravljena lozinka" (M4)           |

Relationships: a theme has many photos; a user has many bookings, announcements and password reset tokens, and at most one review; a pricing package can be chosen in many bookings.

I kept bookings as their own entity instead of folding them into the calendar, because a request has a status (pending, accepted, rejected) and the calendar is just a view of the accepted ones. A booking is always sent by a logged-in user, so the client's name, email and phone come from the `users` table and are not repeated in `bookings`.

The ERD is in `docs/ScreenShots/ERD-EmirPhotography.png` (Lucid document "Emir Photography ERD (Milestone 4)": https://lucid.app/lucidchart/37074127-c7c9-4332-99e6-52df130b5623/edit).

## Database

MySQL database `emir_photography`, schema and sample data in `database/emir_photography.sql`. Every table has an `id` primary key.

| Foreign key               | Points to         | When the parent row is deleted                |
| ------------------------- | ----------------- | --------------------------------------------- |
| `photos.theme_id`         | `themes.id`       | refused, a theme with photos can't be deleted |
| `bookings.user_id`        | `users.id`        | the user's bookings are deleted too (CASCADE) |
| `bookings.pricing_id`     | `pricing_list.id` | the booking stays, `pricing_id` becomes NULL  |
| `reviews.user_id`         | `users.id`        | the user's reviews are deleted too (CASCADE)  |
| `announcements.author_id` | `users.id`        | the announcements are deleted too (CASCADE)   |
| `password_resets.user_id` | `users.id`        | the tokens are deleted too (CASCADE)          |

Database-level rules: `users.email`, `themes.slug` and `reviews.user_id` are UNIQUE (one review per user), `reviews.rating` has a CHECK for 1 to 5.

Columns that exist because the UI needs them:

| Column                              | Used for                                                      |
| ----------------------------------- | ------------------------------------------------------------- |
| `themes.slug`                       | the URL of a filtered gallery, e.g. `#galleries/koncerti`     |
| `themes.color`                      | the accent color the page switches to for that theme          |
| `photos.is_featured`                | photos shown in the home page slideshow                       |
| `announcements.is_active`           | whether the announcement is shown on the home page            |
| `users.status`                      | `active` or `banned`                                          |
| `users.avatar_path`                 | profile picture (optional)                                    |
| `bookings.status`, `reviews.status` | pending / accepted / rejected and pending / approved / hidden |

## Backend architecture

```
request → middleware (security headers, request log, JWT auth, role check) → route → service → DAO → MySQL
                                     error handler (any exception → JSON + error.log)
```

- **Routes** (`backend/routes`) read the input, call one service method and answer with JSON and the right status code. No SQL and no business rules.
- **Services** (`backend/services`) validate the input (with `utils/Validator.php`), apply the business rules and are the only layer that calls the DAOs. They pass only the fields they allow to the DAO, so a client can't write to columns like `id`, `role`, `status`, `user_id` or `path`. The logged-in user always comes from the token (`Flight::get('user')`), never from the request body.
- **DAOs** (`backend/dao`) run the SQL with prepared statements. `BaseDao` has one shared PDO connection, `getAll`, `getById`, `insert`, `update`, `delete`, and a whitelist of writable columns per table (a second protection against mass assignment).
- **Middleware** (`backend/middleware`), registered in `index.php`:
  - `AuthMiddleware`: reads `Authorization: Bearer <token>`, verifies the JWT (HS256, signature, expiry) and loads the user from the database. 401 if the token is missing, invalid or expired, or the account no longer exists; 403 if the account is banned. Because the role is read from the database on every request, a ban or a role change works immediately, not only after the token expires.
  - `RoleMiddleware`: reusable role check, e.g. `->addMiddleware(new RoleMiddleware(Roles::STAFF))`. 403 if the role is not allowed.
  - `RequestLogMiddleware`: writes every request to `logs/info.log`.
  - `ErrorMiddleware`: catches every exception and answers with JSON. Our own exceptions keep their status code and message; anything else becomes 500 with a general message. Stack traces, SQL and paths go only to `logs/error.log`.
  - `SecurityHeadersMiddleware`: adds `X-Frame-Options: DENY`, `Content-Security-Policy`, `X-Content-Type-Options: nosniff`, `Referrer-Policy` and `Cache-Control: no-store` to every API answer.

Business rules in the services:

| Entity        | Rules                                                                                                                                                                                                                                       |
| ------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Users         | valid and unique email, password 8–72 characters with at least one letter and one number, hashed with `password_hash`; new accounts are always `client`; the admin can't be banned, deleted or changed; the password hash is never returned |
| Auth          | 5 failed logins for the same email in 15 minutes → 429; same message for unknown email and wrong password; reset links are random 64-character tokens, stored only as SHA-256 hashes, valid 60 minutes, one use                             |
| Themes        | slug made from the name (č→c, đ→dj...), unique; color in `#RRGGBB`; a theme with photos can't be deleted                                                                                                                                    |
| Photos        | the theme must exist; JPG, PNG or WEBP only, max 8 MB; at most 4 photos in the home page slideshow; the file is deleted together with the row                                                                                               |
| Pricing_List  | name required, price greater than 0                                                                                                                                                                                                         |
| Bookings      | date in the future; the package must exist; Emir can't be booked twice on the same day; only pending requests can be edited or cancelled by the client; the client gets an email on a new request and when it is accepted or rejected       |
| Reviews       | rating 1 to 5, comment 10 to 500 characters; one review per client; new and edited reviews are `pending` until the admin publishes them                                                                                                     |
| Announcements | title and text required, author taken from the token                                                                                                                                                                                        |
| About         | numbers are whole numbers ≥ 0, bio up to 5000 characters                                                                                                                                                                                    |

## API

Base URL locally: `http://localhost/<project-folder>/backend`

| Resource      | Endpoints                                                                                                                                                                    | Who                                                    |
| ------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------ |
| Auth          | `POST /auth/register`, `POST /auth/login`, `POST /auth/forgot-password`, `POST /auth/reset-password`, `GET /auth/me`, `PUT /auth/password`                                   | public / logged in                                     |
| Themes        | `GET /themes`, `GET /themes/{id}`, `POST`, `PUT /themes/{id}`, `DELETE /themes/{id}`                                                                                         | read public, write photographer + admin                |
| Pricing list  | `GET /pricing-list`, `GET /pricing-list/{id}`, `POST`, `PUT`, `DELETE`                                                                                                       | read public, write photographer + admin                |
| Announcements | `GET /announcements` (active), `GET /announcements/all`, `GET/PUT/DELETE /announcements/{id}`, `POST /announcements`                                                         | read public, rest photographer + admin                 |
| Photos        | `GET /photos`, `?theme=sport`, `?featured=1`, `GET /photos/{id}`, `POST /photos` (multipart upload), `PUT`, `DELETE`                                                         | read public, write photographer + admin                |
| Reviews       | `GET /reviews`, `GET /reviews/summary`, `GET /reviews/all`, `GET /reviews/mine`, `GET/PUT/DELETE /reviews/{id}`, `POST /reviews`, `PATCH /reviews/{id}/status`               | write client or admin (own only), moderation admin     |
| Users         | `GET /users`, `?role=client`, `POST /users` (admin), `GET/PUT/DELETE /users/{id}`, `POST /users/{id}/avatar`, `PATCH /users/{id}/status`, `PATCH /users/{id}/role`           | self or admin; photographer sees and bans clients only |
| Bookings      | `GET /bookings/busy-days`, `GET /bookings`, `?status=pending`, `GET/PUT/DELETE /bookings/{id}`, `POST /bookings`, `PATCH /bookings/{id}/status`, `POST /bookings/{id}/email` | client (own only), photographer + admin all            |
| About         | `GET /about`, `PUT /about`, `POST /about/photo`                                                                                                                              | read public, write photographer + admin                |
| Logs          | `GET /logs?file=info` or `?file=error`                                                                                                                                       | admin                                                  |

Every endpoint, with its parameters, request body and all possible responses, is documented in Swagger. Log in with `POST /auth/login`, copy the token and click **Authorize**.

Status codes: `200` OK, `201` created, `400` invalid data or a broken business rule, `401` not logged in / bad or expired token, `403` wrong role, not your record, or banned, `404` not found, `429` too many failed logins, `500` server error (general message, details only in the log), `503` Mailtrap not available.

## Roles and test accounts

| Role         | Test account                                     |
| ------------ | ------------------------------------------------ |
| Admin        | admin@photo.ba / admin123                        |
| Photographer | emir@photo.ba / emir1234                         |
| Client       | amra@example.com / klijent123                    |
| Client       | tarik@example.com / klijent123                   |
| Banned       | lejla@example.com / klijent123 (login gives 403) |

The UI follows the role: the "Kontrolna ploča" link is only shown to the photographer and the admin, "Admin Panel" only to the admin, and the router sends users away from pages their role can't open. The backend checks everything again, so hiding a button is never the only protection.

## External API

Mailtrap, for emails: a confirmation to the client when they send a booking request, an alert to Emir about every new request, a notice to the client when Emir accepts or rejects it, and the "nova lozinka" link (at most one every 2 minutes per account). In the UI the result shows on the booking form (whether the confirmation went out) and in the dashboard (after accept/reject, and a button to send the email again).

I picked email over a calendar API because Google Calendar needs OAuth and that is a lot of setup for a feature the app can do itself. If Mailtrap is down the app keeps working: the request has a timeout, the failure is written to the error log and the user gets a friendly message; bookings are still saved with `email_sent: false`. The API key is in `backend/config/config.php`, which is not committed. The Mailtrap URL is fixed in the config, the user never sends a URL to the server (no SSRF).

## Logging

- `backend/logs/info.log`: every request (`[time] INFO GET /bookings 200 user=2 role=photographer 12ms`), successful logins and registrations, password changes and resets, successful Mailtrap calls.
- `backend/logs/error.log`: unhandled exceptions and database errors (class, message, file and line), failed and blocked logins, every 401/403/429/503 answer, Mailtrap failures.
- The admin reads both logs in the Admin Panel → Logovi. New lines are written without line breaks from the user input, so nobody can fake a log line.

## Security

| Attack                   | Protection                                                                                                                                                                                                                                                                               |
| ------------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| SQL injection            | every query uses PDO prepared statements with placeholders, emulated prepares off; table and column names are never taken from the request (column whitelist in `BaseDao`)                                                                                                               |
| XSS                      | every value from the API is escaped with `Utils.escape()` before it goes into HTML (or set with `textContent`); Content-Security-Policy without `unsafe-inline` scripts; image paths are checked before use                                                                              |
| IDOR                     | services check ownership (`checkOwner`, `checkSelfOrAdmin`): a client can only read and change their own bookings, review and profile; the user id comes from the token                                                                                                                  |
| CSRF                     | the JWT is sent in the `Authorization` header from `localStorage`, never as a cookie, so another site can't make the browser send it; no CORS headers, so other origins can't read answers                                                                                               |
| SSRF                     | the only outgoing request goes to the Mailtrap URL from the config; no endpoint accepts a URL                                                                                                                                                                                            |
| Command injection        | no `exec`, `system`, `shell_exec` or similar anywhere                                                                                                                                                                                                                                    |
| Broken authentication    | bcrypt hashes, strong JWT secret (64 random characters) and expiry, algorithm fixed to HS256 (`alg: none` is rejected), role and ban checked in the database on every request, login throttling (429), the same error for unknown email and wrong password, one-time hashed reset tokens |
| Mass assignment          | services build a new array with only the allowed fields; `role`, `status`, `user_id`, `author_id`, `path` and `password_hash` are set by the server; `BaseDao` ignores any column that is not whitelisted                                                                                |
| Insecure deserialization | no `unserialize`; input is only `json_decode`d into arrays and type-checked                                                                                                                                                                                                              |
| Unrestricted file upload | size limit 8 MB, type checked from the file content (`finfo` + `getimagesize`, must agree), only JPG/PNG/WEBP, random file name with an extension chosen by the server, `assets/uploads/.htaccess` turns off PHP and blocks scripts                                                      |
| Open redirect            | after login the app only goes back to a known route the user's role may open; the reset link is built from `APP_URL` in the config, not from the request                                                                                                                                 |
| Clickjacking             | `X-Frame-Options: DENY` and `frame-ancestors 'none'` (API and `frontend/.htaccess`), plus a small check in `config.js`                                                                                                                                                                   |
| Information disclosure   | `display_errors` off, generic 500 message; `.htaccess` blocks direct access to `backend/config`, `logs`, `vendor`, `dao`, `services`..., and to `.git` and `database` in the project root                                                                                                |

## Frontend

```
frontend/
  index.html          app shell, CSP, loads the scripts
  views/              HTML only, no JS and no AJAX
  js/config.js        API base url (computed from the page url), role names
  js/auth.js          token in localStorage, user from the token payload, logout, show/hide by role
  js/rest-client.js   the ONLY place that calls $.ajax: JSON, Bearer token, 401 → login, 403 → message
  js/utils.js         escaping, toasts, confirm dialog, forms, dates, badges
  js/pages/*-page.js  one script per view: loads data, renders it, handles the forms
                      (home, about, galleries, pricing, booking + calendar, reviews,
                       login, register, reset-password, profile, dashboard, admin)
  js/router.js        hash router with guards (login required, roles, guest-only pages)
```

Forms are validated in the browser first (required, email, lengths, ranges, password strength, matching passwords, busy days, image type and size) and always again on the server.

## Folder structure

```
backend/
  config/       config.php (not committed), config.example.php
  dao/          BaseDao and one DAO per table
  services/     BaseService, one service per entity, AuthService, MailtrapService, LogService
  routes/       one route file per entity
  middleware/   AuthMiddleware, RoleMiddleware, RequestLogMiddleware, ErrorMiddleware, SecurityHeadersMiddleware
  utils/        exceptions, Validator, Roles, Logger, ImageUpload
  logs/         info.log and error.log (not committed)
  public/v1/docs/  Swagger UI, swagger.php, doc_setup.php, paths/
  index.php     front controller
  .htaccess     sends every request to index.php, blocks the internal folders
frontend/  assets (img, uploads), css, js, views, index.html
database/  emir_photography.sql
docs/      ScreenShots/ERD-EmirPhotography.png, AI_LOG.md, postman/
AGENTS.md
```

## Running locally

You need XAMPP (Apache with mod_rewrite and mod_headers, PHP 8.2 or newer, MySQL) and Composer.

1. Put the project folder in `C:\xampp\htdocs` and start Apache and MySQL in the XAMPP control panel.
2. Make sure these extensions are on in `C:\xampp\php\php.ini` (no `;` at the start): `extension=zip`, `extension=curl`, `extension=fileinfo`. Restart Apache after changing it.
3. In phpMyAdmin, open the **Import** tab and import `database/emir_photography.sql`. The file drops and recreates the `emir_photography` database, so the sample data is always fresh.
4. Copy `backend/config/config.example.php` to `backend/config/config.php` and fill in your values: database user and password (XAMPP default: `root`, empty password), a long random `JWT_SECRET` (at least 32 characters, e.g. the output of `php -r "echo bin2hex(random_bytes(32));"`), `APP_URL` (the address of the frontend, used in the reset password email), and for emails the inbox id and API token from your free Mailtrap account.
5. In a terminal in the `backend` folder run `composer install`.
6. Open `http://localhost/<project-folder>/frontend/` and log in with one of the test accounts.

The frontend calls the API on the same server (`.../backend/`), so both must be opened through Apache, not from the file system.

## Testing

- **Postman:** import `docs/postman/EmirPhotography.postman_collection.json` and `EmirPhotography.postman_environment.json`, set `base_url` to your backend url, and run the collection (re-import the SQL file first). 111 requests: it logs in as every role and checks 200, 201, 400, 401, 403, 404 and 503 answers, IDOR and mass assignment cases. For the upload request choose a JPG in the `photo` field. 429: send a wrong password 6 times for the same email.
- **500:** stop MySQL in XAMPP and open `GET /themes`. The answer is `{"error":"Greška na serveru. Pokušajte ponovo."}` with status 500, and `error.log` gets the `PDOException` with file and line.

## Links

- Swagger docs (local): `http://localhost/<project-folder>/backend/public/v1/docs/`
- Live site: TBD (Milestone 5)

## AI use

Documented in `AGENTS.md` and `docs/AI_LOG.md`.
