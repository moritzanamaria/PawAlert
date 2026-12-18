<p align="center">
  <img src="apps/web/public/pawalert-logo.png" alt="PawAlert" width="320">
</p>
 
<p align="center">
  <strong>Report lost and spotted animals in Osijek, Croatia</strong><br>
  Final project, Edunova – Frontend Developer program (FD4)
</p>
 
<p align="center">
  <a href="https://edunova33.origo.hr/">🔗 Demo: edunova33.origo.hr</a>
</p>
 
<p align="center">
  <a href="https://github.com/moritzanamaria/pawalert/actions/workflows/ci.yml"><img src="https://github.com/moritzanamaria/pawalert/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-2d8a68" alt="MIT license"></a>
</p>
 
> **Note:** the version submitted for the course is kept under the tag [`v1.0-edunova`](https://github.com/moritzanamaria/pawalert/tree/v1.0-edunova). I am now developing the project further as PawAlert v2.
 
---
 
## Screenshots
 
<table>
  <tr>
    <td align="center"><img src="docs/screenshots/pocetna.png" alt="Home page" height="480"><br><sub>Home</sub></td>
    <td align="center"><img src="docs/screenshots/katalog.png" alt="Report catalog with filters" height="480"><br><sub>Report catalog</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/screenshots/detalji-slucaja.png" alt="Case details with a map of sightings" height="480"><br><sub>Case details</sub></td>
    <td align="center"><img src="docs/screenshots/nadzorna-ploca.png" alt="Admin dashboard with statistics" height="480"><br><sub>Admin dashboard</sub></td>
  </tr>
</table>
 
<table align="center">
  <tr>
    <td align="center" valign="bottom"><img src="docs/screenshots/mobitel.png" alt="Mobile view" height="480"><br><sub>Mobile view</sub></td>
    <td align="center" valign="bottom"><img src="docs/screenshots/letak.png" alt="Printable flyer with QR code" height="480"><br><sub>Printable flyer (PDF)</sub></td>
  </tr>
</table>
 
## About
 
**PawAlert** is a web app where citizens report lost, found, injured or abandoned animals and follow their sightings on a city map. Each report has a timeline of sightings (where and when the animal was seen), so the animal's movement is visible in one place.
 
### Main features
 
- **Report catalog** with search and filters (report type, species, tags, date)
- **Case details**: map of sightings, timeline (react-chrono) and QR code
- **Reports and sightings**: location picker on the map (Leaflet), image upload and cropping
- **Printable flyer (PDF)** with photo and QR code, ready to put up around the neighbourhood
- **Export** of reports to Word (.docx) and XML
- **Admin dashboard** with statistics (Highcharts)
- **Lookup tables**: report types, animal species, tags (with colours)
- **Users and roles**: registration, login, profile and password change (bcrypt)
- **Test data generator** (faker)
- Mobile-friendly and accessible (skip-to-content link, focus states, contrast)
 
### Roles
 
| Role | Can do |
|---|---|
| Guest | Home, catalog, case details, registration and login |
| User | Everything a guest can, plus new reports and sightings, editing and own profile |
| Admin | All of the above, plus dashboard, overviews, lookup tables, users and test data |
 
## Tech stack
 
| Area | Tools |
|---|---|
| Core | React 19, Vite 8, React Router 7 |
| UI | React-Bootstrap, Bootstrap 5.3, SCSS (sass), react-icons |
| Data | Firebase Firestore (or in-memory / localStorage) |
| Validation and security | Zod, bcryptjs |
| Maps and dates | Leaflet, react-leaflet, react-chrono, react-datepicker, date-fns |
| Export | jsPDF, docx, file-saver, qrcode |
| Charts | Highcharts |
| Other | @faker-js/faker, react-easy-crop, @uiw/react-color |
| Code quality | oxlint |
| Images (server) | PHP scripts in `public/backend/` |
 
### PawAlert v2 (in progress)
 
| Area | Tools |
|---|---|
| API | Laravel 13 (PHP 8.5), REST under `/api/v1` |
| Database | PostgreSQL 18 + PostGIS |
| Tests and quality | Pest, Pint, oxlint |
| Environment | Docker Compose (api, web, db, mailpit, queue) |
| CI | GitHub Actions (style, tests, lint and build on every PR) |
 
Key technical decisions are documented in [`docs/decisions`](docs/decisions): [monorepo](docs/decisions/0001-monorepo.md) and [Laravel + Sanctum](docs/decisions/0002-laravel-sanctum.md).
 
## Running with Docker (v2)
 
You only need [Docker Desktop](https://www.docker.com/products/docker-desktop/); PHP and Node do not have to be installed.
 
```bash
git clone https://github.com/moritzanamaria/pawalert.git
cd pawalert
cp apps/api/.env.example apps/api/.env
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
docker compose up -d --build
docker compose exec api php artisan migrate
```
 
On Windows (PowerShell) use `Copy-Item` instead of `cp`.
 
| Service | Address |
|---|---|
| Frontend (Vite) | http://localhost:5173 |
| API health | http://localhost:8000/api/v1/health |
| Mailpit (local e-mails) | http://localhost:8025 |
| PostgreSQL | localhost:5432 (user and database `pawalert`) |
 
Useful commands:
 
```bash
docker compose exec api php artisan test       # tests (Pest)
docker compose exec api vendor/bin/pint        # PHP code style
docker compose logs -f web                     # frontend logs
docker compose down                            # stop everything
```
 
## Running the frontend only (without Docker)
 
### Requirements
 
- Node.js 20 or newer, npm
- A Firebase project with Firestore (only for the `firebase` data source)
- PHP (only for local image uploads)
 
### Installation
 
```bash
git clone https://github.com/moritzanamaria/pawalert.git
cd pawalert/apps/web
npm install
```
 
### Environment variables
 
Create a `.env` file in `apps/web` (it is **not** committed):
 
```env
VITE_FIREBASE_API_KEY=
VITE_FIREBASE_AUTH_DOMAIN=
VITE_FIREBASE_PROJECT_ID=
VITE_FIREBASE_STORAGE_BUCKET=
VITE_FIREBASE_MESSAGING_SENDER_ID=
VITE_FIREBASE_APP_ID=
```
 
### Data source
 
The data source is selected in `apps/web/src/constants.js`:
 
```js
// localStorage   memorija   firebase
export const DATA_SOURCE = 'firebase'
```
 
The `memorija` (in-memory) and `localStorage` sources do not need Firebase, so they are the quickest way to try the app.
 
### Scripts
 
Run all commands in `apps/web`.
 
```bash
npm run dev       # dev server (http://localhost:5173)
npm run build     # production build in dist/
npm run preview   # preview the build
npm run lint      # oxlint
```
 
### Local image uploads
 
Images are saved by PHP scripts (`spremiSliku.php`, `spremiSlikuFile.php`). In development the app calls them at `http://localhost:8000/backend`, so in a second terminal, in `apps/web`, run:
 
```bash
php -S localhost:8000 -t public
```
 
## Project structure
 
```
apps/
  api/        Laravel API (v2)
  web/        React app
docker/       Dockerfile for the API
docs/
  decisions/  Architecture decision records (ADRs)
  screenshots/
.github/      CI workflow and issue / PR templates
docker-compose.yml
```
 
### Frontend (`apps/web`)
 
All paths are inside `apps/web/`. Folder and file names are in Croatian, as in the original course project.
 
```
src/
  App.jsx            routes (public, signed-in and admin)
  main.jsx           BrowserRouter > LoadingProvider > ModalProvider > AuthProvider > App
  constants.js       route names, data source, localStorage prefixes, image URL
  components/        Navbar, Sidebar, MapView, TragoviMapa, LokacijaPicker, BrandMark,
                     LoadingSpinner, PotvrdaModal, contexts (Auth, Loading, Modal)...
  hooks/             useAuth, useLoading, useModal
  pages/             Home, Katalog, DetaljiSlucaja, NadzornaPloca, MojProfil,
                     GeneriranjePodataka, login/, registracija/, prijave/, tragovi/,
                     tipovi_vrste/, oznake/, operateri/
  services/          per entity: XService (facade) + Memorija / LocalStorage / FireBase
  schemas/           Zod schemas for form validation
  utils/             PDF flyer, Word and XML export, filters, map, image processing
  styles/            SCSS: _varijable.scss + partials, included in main.scss
public/
  backend/           PHP scripts for saving images
  fonts/             fonts for the PDF flyer
```
 
### Service layer
 
Each entity (reports, sightings, types, species, tags, users) has a facade that picks the implementation based on `DATA_SOURCE`, so components do not depend on where the data is stored. All implementations expose the same functions: `get`, `getBySifra`, `dodaj`, `promijeni` and `obrisi`; users also have `prijava` and `promijeniLozinku`.
 
## Author
 
**Anamaria Moritz**: [github.com/moritzanamaria](https://github.com/moritzanamaria)
 
Built as part of the *Frontend Developer* course at [Edunova](https://edunova.hr/).
 