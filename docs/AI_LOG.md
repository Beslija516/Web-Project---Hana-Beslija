# AI Log

## Milestone 1: setup, static frontend, ERD

**AI tools used:** Claude (chat)

**What i used it for:** planning the milestone and the entities, writing a first draft of the readme, helping me set up the folder structure and config template. i created the folders and files myself one by one so i understand them. He saved me a lot of time going back and forth from the requirements document and vs code. i gave him my own docs document with what i wanted the app to be able to do, sent him the project requirements and told him to draft me a readme file.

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

**Where the AI was wrong or gave bad output:**

1. The first readme was way too generic. it had a table of contents, a table in every section and a status banner, making it way longer and more detailed thn it needed to be. I asked for a shorter version, then wrote the intro myself and added real decisions (bookings as their own entity, mailtrap instead of google calendar).

2. The frontend code - a lot of issues arised with the complexity of code AI is capable of writing. I had 3-4 iterations of reading through the pages.js for example and fixing implementations done with who knows what. Even though it wasn't technically wrong, it was too high level for me to follow and there were more straight forward approaches i knew i was capable of doing.

3. AI added javascript code directly into the html files. which usually isn't a problem (index.html is fine). here it would be a problem since HTML scripts written inside a view (about,booking...) don't run when router uses innerHTML. now all the js gets called after the view is in place.

ps. a lot of router.js was made using knowledge from web development 1, then that hand written hardly working code was sent to ai for cleanup and most function implementations.

this file was formatted with Claude chat (numbers, bullets and clear headers) so it wouldn't be all over the place and much easier to read.
