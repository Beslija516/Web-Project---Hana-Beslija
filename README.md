# Web-Project---Hana-Beslija

Web project for the III semester Web Development class

# Emir Sijerčić Photography

A website for Emir Sijerčić, a photographer from Sarajevo (photo.ba / slikanje.ba). Right now his work and prices are scattered and clients have to message him to ask about dates. The goal is one place where people can see his galleries and prices and send a booking request. Emir gets those requests in a dashboard and answers them there.

Emir is a friend of mine, for which I've been wanting to make a web application for close to two years now. It will hopefully stay online for long after this course is finished.

Milestone 1 covered the static frontend, folder structure and the draft ERD. Milestone 2 added the MySQL database (`database/emir_photography.sql`) and the DAO layer (`backend/dao`). Milestone 3 added the services with business rules (`backend/services`), the FlightPHP routes (`backend/routes`), the OpenAPI documentation with Swagger UI (`backend/public/v1/docs`) and the Mailtrap email integration. Milestone 4 adds login with JWT, role-based access, middleware, logging, security hardening and a frontend that is fully connected to the API with AJAX (no static data left).

## What the site does

- **Visitors:** browse galleries by theme, read about Emir, see the price list (Cjenovnik), read reviews.
- **Clients:** register, log in, pick a package, date and time and send a booking request, edit or cancel it while it is pending, follow its status in the profile, leave one rating with a comment, edit their profile and profile picture, change or reset the password, delete the account.
- **Photographer (Emir):** gets an email for every new request, dashboard with all booking requests (accept, reject, resend the email), upload, edit and delete photos and pick up to 4 for the home page slideshow, manage themes, prices and announcements, edit the "O Emiru" page, ban or unban clients.
- **Admin:** everything the photographer can do, plus all users (add a client or photographer, change role, ban, delete), deleting any booking, an overview of all reviews (deleting inappropriate ones), and the info and error logs.

## Stack

PHP 8.2+ with FlightPHP
