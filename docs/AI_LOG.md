# AI Log

## Milestone 1: setup, static frontend, ERD

**AI tools used:** Claude (chat)

**What i used it for:** planning the milestone and the entities, writing a first draft of the readme, helping me set up the folder structure and config template. i created the folders and files myself one by one so i understand them. He saved me a lot of time going back and forth from the requirements document and vs code. i gave him my own docs document with what i wanted the app to be able to do, sent him the project requirements and told him to draft me a readme file. Second-4th commit the AI was used for hands on work. I sent him detailed descriptions on how I would like everything to work together and what styles and looks the pages should have. I would then take his output, proof read it, remove/add parts, and copy to VS code. I've listed some prompts in the next bullet.

**Main prompts:**

- read the project requirements and my app description and plan milestone 1 with me
- draft the readme
- make the readme shorter and more straight forward
- take this AI_LOG i wrote and make it more reader friendly

- help me implement the html pages layout with a detailed description for each page (her i only listed home and o emiru for readability. the prompts are very similar for the rest of the html):
  Home {
  home page: emir Sijercic top left, nav bar “Pocetna”, “O Emiru”, “Galerije”, “Recenzije”. top right “Prijava”, “Naruci se”. all compatable with spapp implementation in routes.js. dark theme, mainly use black with accents depending on the shown photo. show 4 photos, change them using a timer, one photo for each area (koncerti, sport, portreti, dogadjaji), accent color changes together with the photo. timer stops when user leaves the page. under the photos short intro about emir and a “Naruci se” button. then 4 cards for the areas, clicking a card opens galerije already filtered on that area. space for emirs announcements, static for now. footer at the bottom same on every page. }

O Emiru {
o emiru page: same nav bar and footer. photo of emir on one side, short biography on the other, placeholder text until emir sends the real one. numbers under it, years of experience, number of events, number of clients, also placeholders. “Sta snima” part with the 4 areas and one short sentence for each. “Naruci se” button at the end.
}

- please remove all the js from the html files and write it in one prompt so i can copy-paste it to pages.js

- consultations on what to add on admin panel: "apart from crud operations, error logs, banning users, resolving password issues and deleting reviews. what else could we add"

- i want emirs dashboard and my admin panel to look almost the same. same css same styling. his background should be redish, mine should be purpleish. first implement the things we can both do: add/delete photos. ban users. delete reviews. the stat of "how many users" should be shown to both as a number.

**Where the AI was wrong or gave bad output:**

1. The first readme was way too generic. it had a table of contents, a table in every section and a status banner, making it way longer and more detailed thn it needed to be. I asked for a shorter version, then wrote the intro myself and added real decisions (bookings as their own entity, mailtrap instead of google calendar).

2. The frontend code - a lot of issues arised with the complexity of code AI is capable of writing. I had 3-4 iterations of reading through the pages.js for example and fixing implementations done with who knows what. Even though it wasn't technically wrong, it was too high level for me to follow and there were more straight forward approaches i knew i was capable of doing.

3. AI added javascript code directly into the html files. which usually isn't a problem (index.html is fine). here it would be a problem since HTML scripts written inside a view (about,booking...) don't run when router uses innerHTML. now all the js gets called after the view is in place.

4. the AI populated admin panel with fake data which to me seemed unnessesary especially right now with no working database in the background. then made the "change profile role" a one click change which seems like a security risk to me. eg i leave my laptop open and anyone can make anyone else an admin.

ps. a lot of router.js was made using knowledge from web development 1, then that hand written hardly working code was sent to ai for cleanup and most function implementations.

this file was formatted with Claude chat (numbers, bullets and clear headers) so it wouldn't be all over the place and much easier to read.

## Milestone 2: database and DAO layer

**AI tools used:** Claude (chat)

**What i used it for:** i gave Claude the three course readings (02, 03, 04) so it wouldn't go off rails with the code it used. i then sent him my version of the daos and told him to fix and add anything that i missed. later i proof read what he gave me back, removed all that was unnessesary and commited the files.

**Main prompts:**

- use my files and fix everything that isn't following the project requirements. make sure to use only things we learned about in these 3 files.
- here is my sql code, add to all of these empty databases sample data
- please update the readme file to incorporate what we did for milestone 2

**Where the AI was wrong or gave bad output:**

1. Claude added a tests folder and a dao_test.php file that the project doesn't ask for. I asked if it was required, it said it was its own decision, so I didn't add it. I checked the DAOs with one php command instead.

2. The forms didn’t match the database. While checking the frontend against the SQL, the booking form asked for ime, prezime, email and telefon, but bookings only had user_id column.

## Milestone 3: services, routes, OpenAPI, external API

**AI tools used:** Claude (chat)

**What i used it for:** i added the readings for milestone 3 to the project (04 services, 05 presentation layer, 06 OpenAPI). we went step by step, one or two entities at a time. he would send me the service and route files, i pasted them into VS code myself, tested every entity in the browser and in postman and only then commited and moved to the next one. At the end he updated the readme. Before submitting i sent him a zip of the whole project and asked him to check it for inconsistencies. he ran the api against a copy of my database with wrong data, not just correct data, and found problems in two places: the database and the connection between the frontend and the backend

**Main prompts:**

- please read these instructions and we can start work on milestone 3
- is the htaccess something we worked on? something we will learn or something you added?
- is composer mandatory for milestone 3?
- explain swagger documentation
- update the readme file
- read my whole project and check if it follows the lectures, the project requirements and my app description, and if anything is missing or inconsistent

**Where the AI was wrong or gave bad output:**

1. the services had red errors in VS code. the first ThemeService called `$this->dao->getAllSorted()` the same way the reading does with `getByCity()`. it worked when i ran it but the editor marked it red, because in BaseService the dao is saved as a BaseDao which doesnt have those methods. i noticed it right away and asked about it. we fixed it by giving every service its own typed dao (`private ThemeDao $themeDao`) and calling the special methods on that one.

2. when i added photos and reviews the new index.php already required the pricing and announcement files, which i didnt have yet. the whole api crashed with a php error that showed the full path of my project on my computer. i saw it in the browser when testing /photos and fixed it by adding the missing files. it also showed me why we cant show file paths in errors, the middleware in milestone 4 has to catch this.

3. the first version of swagger.php gave empty documentation. the fix was to require doc_setup.php and all the paths files first, which is also how the course slides do it.

the next cases came from the check of the whole project before submitting:

4.  every error answer from the api was empty. the error handler in index.php used Flight::json() like reading 05 does, and i only tested the happy paths in postman, so it looked fine. when the api was tested with wrong data, every 400 and 503 came back as an empty 200. so i added the error paths to the code.

5.  the readme told me to open the frontend with php -S localhost:8000 (or live server) while the backend runs on apache. those are two different origins, so in milestone 4 the browser would block the ajax calls to the backend. the fix was to open the frontend through the same apache

6.  the readme claude with my instructions said the sql file creates the database itself, but there was no CREATE DATABASE in it, so the import failed if no database was selected first. i added CREATE DATABASE IF NOT EXISTS and USE at the top. the ERD was also still the milestone 1 draft and was missing the columns we added in milestone 2 (themes.slug, themes.color, photos.is_featured, users.avatar_path, announcements.is_active), so I made a new one in lucidchart from the current schema.

## Milestone 4: authentication, middleware, logging, connected frontend

**AI tools used:** Claude (Claude Code style agent with a terminal)

**What i used it for:** i gave Claude the course repository up to week 10 (campus-events-app) and the readings 09 to 12 (api testing, ajax, frontend mvc, frontend validations) and then a zip of my whole project. i asked it to finish milestone 4 following the structure from the course repo wherever something similar exists there, and to add the security protections from the lectures (sql injection, xss, idor, csrf, ssrf, command injection, broken auth, mass assignment, insecure deserialization, unrestricted upload, open redirect, clickjacking). it read the project, listed the bugs it found, wrote the code, and tested every route and the whole UI (login as every role, booking, photo upload, price change, rating, moderation) before giving it back. the frontend follows week 10: config.js, auth.js, rest-client.js as the only place with $.ajax, utils.js and one page script per view. i kept my own hash router and design.

**Main prompts:**

- go through the campus-events-app repo until week 10 and the 4 new readings, then you will get a zip of my project
- do everything that needs to be done for milestone 4. i want to be able to login, test the role based access, test all the routes (200 201 400 403 404 500), upload photos, update prices, add a rating and book an appointment. use the structure from the git repo, if something isnt in the repo make it as simple as possible
- add all the necessary security features so that none of these are possible: sql injection, xss, idor, csrf, ssrf, command injection, broken authentication, mass assignment, insecure deserialization, unrestricted file upload, open redirect, clickjacking

**Problems found in my milestone 3 code:**

1. `PUT /auth/password` called `AuthService::changePassword()`, which did not exist, so the route always answered 500. Now AuthService passes the call to UserService.
2. config.php had the JWT secret `change-me`. firebase/php-jwt 7 refuses HMAC keys shorter than 32 bytes, so login would crash with a 500 even with the right password. The secret is now 64 random hex characters, and config.php has the same functions as config.example.php again (`DB_PORT`, `JWT_EXPIRATION` instead of `JWT_EXPIRES_IN`).
3. `ExternalServiceException` was declared twice (services/ExternalServiceException.php and utils/exceptions.php). If both files had been loaded, PHP would stop with "cannot redeclare class". The extra file was deleted.
4. utils/Validator.php was empty. It now has the helpers from the course repo, used by all services.
5. the sample bookings were in the past (november 2026), so the dashboard demo had nothing to accept. The dates were moved to december 2026 and january 2027.

**Where the AI was wrong or gave bad output:**

1. the photo upload in the dashboard did not work in the browser even though the API test passed. *How noticed:* the UI test showed `POST /photos 400` in info.log, with the message "Fotografija je obavezna". *What was wrong:* the AI built the upload with `new FormData(form)`, but the file input `#ph-file` had no `name` attribute, so the browser never sent the file. *Fix:* the page script now appends the file explicitly with `data.append('photo', file)`.
2. the phone field in register and profile had `pattern="[0-9 +/\-]{6,30}"`. *How noticed:* the browser console showed "Invalid regular expression ... Invalid character in character class" and the profile form could not be submitted. *What was wrong:* newer Chrome compiles `pattern` with the `v` regex flag, where `/` must be escaped inside a character class. *Fix:* `pattern="[0-9 +\/\-]{6,30}"`, checked with `new RegExp(..., 'v')`.
3. after login the app sent the user back to the page they wanted before logging in, but it did not check the role. A client who had first clicked "Kontrolna ploča" was sent to the dashboard, blocked by the guard and dropped on the home page. *Fix:* `Router.canReturnTo()` only allows a known route that the role may open (this also prevents an open redirect, because the value is never used as a url).
4. dates were formatted with `toLocaleDateString('bs-BA')`, which printed "2026 M10 29" in a browser without the bosnian locale. *Fix:* `Utils.formatDate` now builds `dd.mm.yyyy.` by hand.
5. in its own test script the AI expected client Tarik to be able to write a review, but the sample data already has one review from him and the one-review-per-client rule correctly answered 400. The test was wrong, not the code. *Fix:* the test first deletes his old review as admin.

**Second review pass:** i asked Claude to go over everything once more. it compared the project with my own app description and the "later iterations" notes and found things that were still missing or only half done: photo comments (in my app description), the availability calendar and a separate Cjenovnik page, an email to Emir for every new request, the admin could not create users or delete bookings from the UI (the requirement says admin can CRUD all entities), "Šta snima" on the about page and the photo collages on login/register were still hard-coded, "zaboravljena lozinka" could be used to spam someone's inbox, uploads would crash if the fileinfo extension is off in XAMPP, the Swagger body for forgot-password used the wrong schema, and the ERD did not have the new tables. all of these were added or fixed, the ERD was redrawn in Lucid ("Emir Photography ERD (Milestone 4)") and exported to docs/ScreenShots, and the database got UNIQUE on reviews.user_id and a CHECK for the rating.

6. in the second pass the AI's own browser test failed on "login with reset password". *What was wrong:* the test, not the app: an earlier step in the same test had deleted that user as admin. *How noticed:* the user was missing from the database copy. *Fix:* the test resets the password of a user that still exists. A second test step failed because a logged-in user was correctly redirected away from the guest-only reset page; the test now logs out first.

**How it was tested:** the API was run against a copy of the database and checked with 208 automatic requests (every endpoint, every status code, forged and expired tokens, `alg: none`, sql injection strings, IDOR between two clients, mass assignment of `role`, `status`, `user_id`, `path`, uploads of a php file, a php file renamed to jpg, an svg and a gif/php polyglot, log path traversal, login throttling, reset email throttling). The UI was clicked through in headless chrome as guest, new client, client, photographer and admin (76 checks: register, login, calendar booking, edit/cancel booking, review, comments, profile and avatar, password change and reset, photo upload/edit/delete, prices, themes, announcements, moderation, roles, logs, account delete, mobile layout; no console errors, xss payloads shown as text). The postman collection in docs/postman (111 requests) was run the same way. 500 was tested by breaking a table: the client gets a general message, error.log gets the PDOException with file and line.
