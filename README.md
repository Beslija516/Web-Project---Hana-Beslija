# Web-Project---Hana-Beslija

Web project for the III semester Web Development class

# Emir Sijerčić Photography

A website for Emir Sijerčić, a photographer from Sarajevo (photo.ba / slikanje.ba). Right now his work and prices are scattered and clients have to message him to ask about dates. The goal is one place where people can see his galleries and prices and send a booking request. Emir gets those requests in a dashboard and answers them there.

Emir is a friend of mine, for which I've been wanting to make a web application for close to two years now. It will hopefully stay online for long after this course is finished.

Milestone 1 covered the static frontend, folder structure and the draft ERD. Milestone 2 added the MySQL database (`database/emir_photography.sql`) and the DAO layer (`backend/dao`). Milestone 3 adds the services with business rules (`backend/services`), the FlightPHP routes (`backend/routes`), the OpenAPI documentation with Swagger UI (`backend/public/v1/docs`) and the Mailtrap email integration.

## What the site does

- **Visitors and clients:** browse galleries by theme (koncerti, sport, portreti, događaji), read about Emir, register, send a booking request, follow the status of their requests in their profile, leave a review.
- **Photographer (Emir):** accept or reject booking requests, upload and delete photos, manage themes and prices, post announcements that show up on the home page.
- **Admin:** manage users, ban or unban accounts, moderate reviews, read the logs.

Pages in the static frontend: Home, About, Galleries, Reviews, Booking form, Login / Register / Password reset, Client profile, Photographer dashboard, Admin panel.

Planned for later milestones: a public pricing page (data is already in `pricing_list`) and a calendar that shows the accepted bookings.

## Stack

PHP with FlightPHP (REST API) and PDO, MySQL, JWT for auth, OpenAPI/Swagger for docs (swagger-php). Frontend is plain HTML, CSS and JS with Bootstrap 5, built as a single-page app with hash routing. Libraries are installed with Composer.

## Entities

| Entity        | What it is                                                       |
| ------------- | ---------------------------------------------------------------- |
| Users         | Accounts for all three roles                                     |
| Themes        | Gallery categories                                               |
| Photos        | Portfolio images, each belongs to one theme                      |
| Pricing_List  | Packages and rates                                               |
| Bookings      | A client's request for a session, linked to a user and a package |
| Reviews       | Rating and comment from a user                                   |
| Announcements | Public notices posted by the photographer                        |

Relationships: a theme has many photos; a user has many bookings, reviews and announcements; a pricing package can be chosen in many bookings.

I kept bookings as their own entity instead of folding them into the calendar, because a request has a status (pending, accepted, rejected) and the calendar is just a view of the accepted ones. A booking is always sent by a logged-in user, so the client's name, email and phone come from the `users` table and are not repeated in `bookings`.

The ERD is in `docs/ScreenShots/ERD-EmirPhotography.png`.

## Database

MySQL database `emir_photography`, schema and sample data in `database/emir_photography.sql`. Every table has an `id` primary key.

| Foreign key               | Points to         | When the parent row is deleted                |
| ------------------------- | ----------------- | --------------------------------------------- |
| `photos.theme_id`         | `themes.id`       | refused, a theme with photos can't be deleted |
| `bookings.user_id`        | `users.id`        | the user's bookings are deleted too (CASCADE) |
| `bookings.pricing_id`     | `pricing_list.id` | the booking stays, `pricing_id` becomes NULL  |
| `reviews.user_id`         | `users.id`        | the user's reviews are deleted too (CASCADE)  |
| `announcements.author_id` | `users.id`        | the announcements are deleted too (CASCADE)   |

Columns that exist because the UI needs them:

| Column                              | Used for                                                      |
| ----------------------------------- | ------------------------------------------------------------- |
| `themes.slug`                       | the URL of a filtered gallery, e.g. `#galleries/koncerti`     |
| `themes.color`                      | the accent color the page switches to for that theme          |
| `photos.is_featured`                | photos shown in the home page slideshow                       |
| `announcements.is_active`           | whether the announcement is shown on the home page            |
| `users.status`                      | `active` or `banned` (admin bans users)                       |
| `users.avatar_path`                 | profile picture (optional)                                    |
| `bookings.status`, `reviews.status` | pending / accepted / rejected and pending / approved / hidden |

## Backend architecture

The backend has three layers. Each layer only talks to the one directly below it.

```
route (HTTP, JSON, status codes) → service (validation, business rules) → DAO (SQL, PDO) → MySQL
```

- **Routes** (`backend/routes`) read the input, call one service method and answer with JSON and the right status code. No SQL and no business rules.
- **Services** (`backend/services`) validate the input, apply the business rules and are the only layer that calls the DAOs. Every service extends `BaseService`. They pass only the fields they allow to the DAO (allow-list), so a client can't write to columns like `id`, `role` or `status`. `MailtrapService` is the only service without a DAO: it calls the external API.
- **DAOs** (`backend/dao`) run the SQL with prepared statements. Every DAO extends `BaseDao`, which opens the PDO connection and has `getAll`, `getById`, `insert`, `update` and `delete`.
- **`backend/index.php`** is the front controller: `.htaccess` sends every request to it. It registers the services, loads the routes and has one central error handler: validation errors become 400 with the message, an unavailable external API becomes 503 with a friendly message, everything else becomes 500 with a general message, and the real error goes to the log.

Business rules in the services:

| Entity        | Rules                                                                                                                                                                                                                                           |
| ------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Users         | valid and unique email, password at least 8 characters and hashed, new accounts are always `client`, the admin can't be banned, deleted or changed, the password hash is never returned                                                         |
| Themes        | unique slug (lowercase letters, numbers, dashes), color in `#RRGGBB` format, a theme with photos can't be deleted                                                                                                                               |
| Photos        | the theme must exist, JPG, PNG or WEBP only, at most 4 photos in the home page slideshow                                                                                                                                                        |
| Pricing_List  | name required, price greater than 0                                                                                                                                                                                                             |
| Bookings      | the date must be in the future, the package must exist, banned users can't book, Emir can't be booked twice on the same day, only pending requests can be edited, the client gets an email on a new request and when it is accepted or rejected |
| Reviews       | rating is a whole number from 1 to 5, one review per user, banned users can't review, new and edited reviews are always `pending` until moderated                                                                                               |
| Announcements | title and text required, only the photographer or the admin can post                                                                                                                                                                            |

## API

Base URL locally: `http://localhost/<project-folder>/backend`

| Resource      | Endpoints                                                                                                                                                        |
| ------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Themes        | `GET /themes`, `GET /themes/{id}`, `POST /themes`, `PUT /themes/{id}`, `DELETE /themes/{id}`                                                                     |
| Pricing list  | `GET /pricing-list`, `GET /pricing-list/{id}`, `POST /pricing-list`, `PUT /pricing-list/{id}`, `DELETE /pricing-list/{id}`                                       |
| Announcements | CRUD on `/announcements`, `GET /announcements?active=1` for the home page                                                                                        |
| Photos        | CRUD on `/photos`, `GET /photos?theme=sport`, `GET /photos?featured=1` for the slideshow                                                                         |
| Reviews       | CRUD on `/reviews`, `GET /reviews?status=approved`, `GET /reviews/average`, `PATCH /reviews/{id}/status`                                                         |
| Users         | CRUD on `/users`, `GET /users?role=client`, `GET /users/{id}/bookings`, `PATCH /users/{id}/status`, `PATCH /users/{id}/role`                                     |
| Bookings      | CRUD on `/bookings`, `GET /bookings?status=pending`, `PATCH /bookings/{id}/status` (accept or reject), `POST /bookings/{id}/email` (send the status email again) |

Every endpoint, with its parameters, request body and all possible responses, is documented in Swagger (see Links).

Status codes: `200` OK, `201` created, `400` invalid data or a broken business rule, `404` not found, `500` server error, `503` the external API (Mailtrap) is not available. `401` and `403` come with login and roles in Milestone 4.

## Roles

| Role         | Test account                  |
| ------------ | ----------------------------- |
| Admin        | admin@photo.ba / admin123     |
| Photographer | emir@photo.ba / emir1234      |
| Client       | amra@example.com / klijent123 |

The accounts are in the sample data (passwords are stored as bcrypt hashes). Logging in with them works from Milestone 4.

## External API

Mailtrap, for emails: a confirmation to the client when they send a booking request, and a notice when Emir accepts or rejects it. In Milestone 3 the result is part of the API answers (`email_sent` on bookings, and `POST /bookings/{id}/email`). In Milestone 4 it shows up in the UI: on the booking form (confirmation after sending) and on the photographer dashboard (whether the email went out, with a button to send it again). Planned for later: an alert to Emir about new requests and password reset links.

I picked email over a calendar API because Google Calendar needs OAuth and that is a lot of setup for a feature the app can do itself. If Mailtrap is down the app keeps working: the request has a timeout, the failure is written to the error log and the user gets a friendly message. The API key is in `backend/config/config.php`, which is not committed.

How it works: `MailtrapService` sends the email with cURL to the Mailtrap Sandbox API (emails land in a test inbox, not real mailboxes). `BookingService` sends one automatically after a new booking and after Emir accepts or rejects it; the response then has `email_sent: true` or `false`. `POST /bookings/{id}/email` sends it again. If Mailtrap fails, that endpoint answers `503` with a friendly message, while saving and changing bookings keeps working. To try it, add your Mailtrap inbox id and API token to `config.php`.

## Folder structure

```
backend/
  config/       config.php (not committed), config.example.php
  dao/          BaseDao and one DAO per table
  services/     BaseService, one service per entity, MailtrapService
  routes/       one route file per entity
  middleware/   Milestone 4
  logs/         info.log and error.log (not committed)
  public/v1/docs/  Swagger UI, swagger.php, doc_setup.php, paths/
  index.php     front controller
  .htaccess     sends every request to index.php
  composer.json
frontend/  assets, css, js, views, index.html
database/  emir_photography.sql
docs/      ScreenShots/ERD-EmirPhotography.png, AI_LOG.md
AGENTS.md
```

## Running locally

You need XAMPP (Apache, PHP 8.2 or newer, MySQL) and Composer.

1. Put the project folder in `C:\xampp\htdocs` and start Apache and MySQL in the XAMPP control panel.
2. Make sure the zip and curl extensions are on: in `C:\xampp\php\php.ini` the lines `extension=zip` and `extension=curl` must not start with `;`. Restart Apache after changing it.
3. In phpMyAdmin, open the **Import** tab (no database needs to be selected) and import `database/emir_photography.sql`. The file creates the `emir_photography` database itself. If you imported an older version before, drop the old database first.
4. Copy `backend/config/config.example.php` to `backend/config/config.php` and fill in your values (XAMPP default: user `root`, empty password). For emails, add the inbox id and API token from your free Mailtrap account (Sandboxes → your inbox, and Settings → API Tokens).
5. In a terminal in the `backend` folder run:

```
   composer install
```

This downloads FlightPHP and swagger-php into `backend/vendor`. 6. Open `http://localhost/<project-folder>/backend/themes`. You should see the themes as JSON.

Frontend:

```
php -S localhost:8000 -t frontend
```

then open http://localhost:8000. Hash URLs mean no server config is needed.
Or use live server extension on index.html.

## Links

- Swagger docs (local): `http://localhost/<project-folder>/backend/public/v1/docs/`
- Live site: TBD (Milestone 5)

## AI use

Documented in `AGENTS.md` and `docs/AI_LOG.md`.
