# Web-Project---Hana-Beslija

Web project for the III semester Web Development class

# Emir Sijerčić Photography

A website for Emir Sijerčić, a photographer from Sarajevo (photo.ba / slikanje.ba). Right now his work and prices are scattered and clients have to message him to ask about dates. The goal is one place where people can see his galleries and prices and send a booking request. Emir gets those requests in a dashboard and answers them there.

Emir is a friend of mine, for which I've been wanting to make a web application for close to two years now. It will hopefully stay online for long after this course is finished.

Milestone 1 covered the static frontend, folder structure and the draft ERD. Milestone 2 adds the MySQL database (`database/emir_photography.sql`) and the DAO layer (`backend/dao`).

## What the site does

- **Visitors and clients:** browse galleries by theme (koncerti, sport, portreti, događaji), read about Emir, register, send a booking request, follow the status of their requests in their profile, leave a review.
- **Photographer (Emir):** accept or reject booking requests, upload and delete photos, manage themes and prices, post announcements that show up on the home page.
- **Admin:** manage users, ban or unban accounts, moderate reviews, read the logs.

Pages in the static frontend: Home, About, Galleries, Reviews, Booking form, Login / Register / Password reset, Client profile, Photographer dashboard, Admin panel.

Planned for later milestones: a public pricing page (data is already in `pricing_list`) and a calendar that shows the accepted bookings.

## Stack

PHP with FlightPHP (REST API) and PDO, MySQL, JWT for auth, OpenAPI/Swagger for docs. Frontend is plain HTML, CSS and JS with Bootstrap 5, built as a single-page app with hash routing.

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

The DAO layer has a `BaseDao` with the shared PDO connection and CRUD methods (`getAll`, `getById`, `insert`, `update`, `delete`), all with prepared statements. It follows the BaseDao from the course reading (Reading 03). Every table has its own DAO that extends it: `UserDao`, `ThemeDao`, `PhotoDao`, `PricingListDao`, `BookingDao`, `ReviewDao`, `AnnouncementDao`. The child DAOs only add the queries that are special for their table, for example `BookingDao::getByUserId()` for the client's profile and `ThemeDao::getBySlug()` for filtered galleries.

## Roles

| Role         | Test account                  |
| ------------ | ----------------------------- |
| Admin        | admin@photo.ba / admin123     |
| Photographer | emir@photo.ba / emir123       |
| Client       | amra@example.com / klijent123 |

The accounts are in the sample data (passwords are stored as bcrypt hashes). Logging in with them works from Milestone 4.

## External API

Mailtrap, for emails: a confirmation to the client when they send a booking request, an alert to Emir about the new request, the client's notice when Emir accepts or rejects it, and password reset links. In the UI it shows up on the booking form (confirmation after sending), on the password reset page and on the photographer dashboard (whether the email went out).

I picked email over a calendar API because Google Calendar needs OAuth and that is a lot of setup for a feature the app can do itself. If Mailtrap is down the app should keep working, log the error and show a friendly message.

## Folder structure

```
backend/   config, dao, middleware, routes, services, logs (logs are not committed)
frontend/  assets, css, js, views, index.html
database/  emir_photography.sql
docs/      ScreenShots/ERD-EmirPhotography.png, AI_LOG.md
AGENTS.md
```

## Running locally

Frontend:

```
php -S localhost:8000 -t frontend
```

then open http://localhost:8000. Hash URLs mean no server config is needed.
Or use live server extension on index.html.

Database (XAMPP):

1. Start Apache and MySQL in the XAMPP control panel.
2. In phpMyAdmin, open the **Import** tab (no database needs to be selected) and import `database/emir_photography.sql`. The file creates the `emir_photography` database itself. If you imported an older version before, drop the old database first.
3. Copy `backend/config/config.example.php` to `backend/config/config.php` and fill in your values (XAMPP default: user `root`, empty password).

`composer install` and the API come with Milestone 3.

## Links

- Swagger docs: TBD (Milestone 3)
- Live site: TBD (Milestone 5)

## AI use

Documented in `AGENTS.md` and `docs/AI_LOG.md`.
