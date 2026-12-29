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

**AI tools used:** Claude (agent with a terminal)

**What i used it for:** i gave Claude the course repo up to week 10 and readings 09 to 12, then my project. it wrote JWT login, the middleware (auth, role, request log, error, security headers), info and error logs, connected the whole frontend with AJAX following week 10 (rest-client.js as the only place with $.ajax, one page script per view) and added the security protections from the lectures. at the end i went through the app page by page with Claude and removed what didn't fit: photo comments, the booking calendar, the Postman collection, fake data in the sql file, and the event/client counters on the about page. i also redesigned the booking, about, pricing and home pages.

**Main prompts:**

- do everything that needs to be done for milestone 4, use the structure from the course repo, if something isnt in the repo make it as simple as possible
- add security features so that sql injection, xss, idor, csrf, ssrf, broken authentication, mass assignment, unrestricted file upload, open redirect and clickjacking are not possible
- remove comments on single photos and the calendar on the booking page completely, no fake data in the database
- redo the erd diagram now that we removed some functionalities

**Where the AI was wrong:**

1. photo upload didn't work in the browser even though the API test passed. info.log showed `POST /photos 400` "Fotografija je obavezna".the file input had no `name`, so `new FormData(form)` never sent the file. the file is added with data.append('photo', file).

2. AboutPaths.php was a copy of `AuthPaths.php` (`class AuthPaths`). comparing paths files with route files. swagger.php loads all paths files, so PHP stopped with "cannot redeclare class" and Swagger broke. a real `AboutPaths` class for the /about routes.

3. the AI filled the sql file with made up clients, bookings, reviews and comments. deleted photo comments still showed up in the dashboard. a new sql file without fake data, re-imported, and a "no fake data" rule in AGENTS.md.

4. after the booking page rewrite the form did nothing and put the data into the url. the url had `?pricing_id=&event_datetime=...`. Chrome used the old booking-page.js from cache, which crashed looking for the removed calendar. cleared the cache, and while working i keep F12 open with "Disable cache".

5. generally the biggest problem i had this milestone was removing all the unnessesary things claude added in the process. there are still lots of weird texts, redundant buttons and weird style choices on some parts of the app which i have to go over again.

**How it was tested:** every route was called with correct data, wrong data, no token and the wrong role (200, 201, 400, 401, 403, 404, 500), and i clicked through the app as admin, photographer and client. i checked every single button, request, even forgotten password through the API. Swagger was generated and checked after the last changes to About php.

## Milestone 5: frontend MVC, validations, deployment

**AI tools used:** Claude (agent with a terminal, my GitHub branch and a browser)

**What i used it for:** splitting the frontend into js/services (the only files that send requests) and js/controllers, following week 11 of campus-events. making the frontend and backend validations match, a security check, and then limits on registrations and booking requests. light and dark mode, redesign of the pages, tables shown as cards on phones, booking duration with a rule for busy times, real emails through Mailtrap, and help with choosing the hosting and deploying the site.

**Main prompts:**

- compare the frontend and backend validation rules, don't change anything
- find all the ways someone could break the app once it goes live, don't change anything before my green light
- do the MVC like it was done in campus-events
- add light and dark mode, keep dark mode the same, read the browser preference and remember the choice
- the email button sends an empty email, emir needs a window where he can write a message to the client

**Where the AI was wrong:**

1. texts showed up under the gallery photos. they were meant to be hidden, only for Google, but the gallery displays descriptions. i saw them on the page. they were removed and a rule was added to AGENTS.md.

2. on phones there was a line behind the text on the home page. the photo that slowly zooms in slid out of its frame, and the AI had tested with animations turned off. i found it in the phone view and the header was redone.

3. light mode looked washed out and had a different layout than dark mode. i noticed it when switching between them. it was redone several times, now only the colors change.

4. the email button on the dashboard only sent the same status email again. i tested it and got two emails that looked empty. now a window opens where Emir writes his own message, and the server adds the booking details and signature.

5. the AI added a "Česta pitanja" section i didn't ask for, and comments in the code even though AGENTS.md forbids them. both were removed.

**How it was tested:** the whole site was clicked through before and after the MVC change, with 269 identical requests. with 60 registrations at once only 5 went through. double clicking a form sends one request instead of two. the pages were checked on several phone sizes in both modes, and after the deployment i opened the live site to check that it reads from the hosted database.
