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
