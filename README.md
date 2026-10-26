*** BITNO *** Trenutno se admin panel, profil i dashboard mogu accessat samo pomocu #admin, #profile, #dashboard u https pozivu. dugmad su implementirana i sakrivena sa d-none u zadnjem commitu. te 3 rute ce u kasnijim milstonima biti protected i role based (kada implementiram log-in) ***

# Web-Project---Hana-Beslija

Web project for the III semester Web Development class

# Emir Sijerčić Photography

A website for Emir Sijerčić, a photographer from Sarajevo (photo.ba / slikanje.ba). Right now his work and prices are scattered and clients have to message him to ask about dates. The goal is one place where people can see his galleries, check which days are free, and send a booking request. Emir gets those requests in a dashboard and answers them there.

Emir is a friend of mine, for which I've been wanting to make a web application for close to two years now. It will hopefully stay online for long after this course is finished.

Milestone 1 only covers the static frontend, folder structure and the draft ERD

## What the site does

- **Visitors and clients:** browse galleries by theme (weddings, birthdays...), read about Emir, see prices, check the calendar, register, send a booking request, leave a review.
- **Photographer (Emir):** accept or reject booking requests, upload and delete photos, post announcements that show up on the home page.
- **Admin:** manage users, ban or unban accounts, moderate reviews.

Pages in the static frontend: Home, About, Calendar, Booking form, Pricing, Galleries, Login / Register / Password reset, Client profile, Photographer dashboard, Admin panel.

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

I kept bookings as their own entity instead of folding them into the calendar, because a request has a status (pending, accepted, rejected) and the calendar is just a view of the accepted ones. The ERD is in docs folder, docs->ScreenShorts->ERD-EmirPhotography

## Roles

| Role         | Test account |
| ------------ | ------------ |
| Admin        | TBD          |
| Photographer | TBD          |
| Client       | TBD          |

Test accounts will be added with authentication in Milestone 4.

## External API

Mailtrap, for emails: a confirmation to the client when they send a booking request, an alert to Emir about the new request, and password reset links. In the UI it shows up on the booking form (confirmation after sending) and on the photographer dashboard (whether the email went out).

I picked email over a calendar API because Google Calendar needs OAuth and that is a lot of setup for a feature the app can do itself. If Mailtrap is down the app should keep working, log the error and show a friendly message.

## Folder structure

```
backend/   config, dao, middleware, routes, services, logs (logs are not committed)
frontend/  assets, css, js, views, index.html
database/  .sql file (Milestone 2)
docs/      erd.png, AI_LOG.md
AGENTS.md
```

## Running locally

For Milestone 1 only the frontend exists:

```
php -S localhost:8000 -t frontend
```

then open http://localhost:8000. Hash URLs mean no server config is needed.
Or use live server extension on index.html.

The full setup (import the .sql file, copy `backend/config/config.example.php` to `config.php` and fill in database, JWT secret and Mailtrap key, `composer install`) comes with the backend in Milestones 2 to 4.

## Links

- Swagger docs: TBD (Milestone 3)
- Live site: TBD (Milestone 5)

## AI use

Documented in `AGENTS.md` and `docs/AI_LOG.md`.
