<p align="center">
  <img src="apps/web/public/pawalert-logo.png" alt="PawAlert" width="320">
</p>

<p align="center">
  <strong>Prijava izgubljenih i viđenih životinja u Osijeku</strong><br>
  Završni projekt, Edunova – Frontend developer (FD4)
</p>

<p align="center">
  <a href="https://edunova33.origo.hr/">🔗 Demo: edunova33.origo.hr</a>
</p>

<p align="center">
  <a href="https://github.com/moritzanamaria/pawalert/actions/workflows/ci.yml"><img src="https://github.com/moritzanamaria/pawalert/actions/workflows/ci.yml/badge.svg" alt="CI"></a>
  <a href="LICENSE"><img src="https://img.shields.io/badge/license-MIT-2d8a68" alt="MIT license"></a>
</p>

>  **Napomena:** verzija predana na tečaju sačuvana je pod tagom [`v1.0-edunova`](https://github.com/moritzanamaria/pawalert/tree/v1.0-edunova). Projekt nastavljam razvijati kao PawAlert v2.
---

## Izgled aplikacije
 
<table>
  <tr>
    <td align="center"><img src="docs/screenshots/pocetna.png" alt="Početna stranica" height="480"><br><sub>Početna</sub></td>
    <td align="center"><img src="docs/screenshots/katalog.png" alt="Katalog prijava s filtrima" height="480"><br><sub>Katalog prijava</sub></td>
  </tr>
  <tr>
    <td align="center"><img src="docs/screenshots/detalji-slucaja.png" alt="Detalji slučaja s kartom tragova" height="480"><br><sub>Detalji slučaja</sub></td>
    <td align="center"><img src="docs/screenshots/nadzorna-ploca.png" alt="Nadzorna ploča sa statistikom" height="480"><br><sub>Nadzorna ploča</sub></td>
  </tr>
</table>
 
<table align="center">
  <tr>
    <td align="center" valign="bottom"><img src="docs/screenshots/mobitel.png" alt="Prikaz na mobitelu" height="480"><br><sub>Prikaz na mobitelu</sub></td>
    <td align="center" valign="bottom"><img src="docs/screenshots/letak.png" alt="Letak za ispis s QR kodom" height="480"><br><sub>Letak za ispis (PDF)</sub></td>
  </tr>
</table>
 
## O projektu

**PawAlert** je web aplikacija u kojoj građani prijavljuju izgubljene, pronađene, ozlijeđene ili napuštene životinje i prate njihove tragove na karti grada. Svaka prijava ima vremensku crtu tragova (gdje je i kada životinja viđena), pa se kretanje životinje vidi na jednom mjestu.

### Glavne mogućnosti

- **Katalog prijava** s pretragom i filtrima (tip prijave, vrsta, oznake, datum)
- **Detalji slučaja**: karta s tragovima, vremenska crta (react-chrono) i QR kod
- **Prijava i tragovi**: odabir lokacije na karti (Leaflet), upload i obrezivanje slike
- **Letak za ispis (PDF)** s fotografijom i QR kodom, spreman za lijepljenje po kvartu
- **Izvoz** prijava u Word (.docx) i XML
- **Nadzorna ploča** sa statistikom (Highcharts), samo za administratora
- **Šifrarnici**: tipovi prijava, vrste životinja, oznake (s bojom)
- **Korisnici i uloge**: registracija, prijava, moj profil i promjena lozinke (bcrypt)
- **Generiranje testnih podataka** (faker)
- Prilagođeno mobitelu, s pristupačnim elementima (poveznica „Preskoči na sadržaj”, fokus, kontrast)

### Uloge

| Uloga | Što može |
|---|---|
| Gost | Početna, katalog, detalji slučaja, registracija i prijava |
| Korisnik | Sve što i gost, plus nove prijave i tragovi, uređivanje i moj profil |
| Admin | Sve navedeno, plus nadzorna ploča, pregledi, šifrarnici, operateri i generiranje podataka |

## Tehnologije

| Područje | Alati |
|---|---|
| Osnova | React 19, Vite 8, React Router 7 |
| Izgled | React-Bootstrap, Bootstrap 5.3, SCSS (sass), react-icons |
| Podaci | Firebase Firestore (ili memorija / localStorage) |
| Validacija i sigurnost | Zod, bcryptjs |
| Karte i vrijeme | Leaflet, react-leaflet, react-chrono, react-datepicker, date-fns |
| Izvoz | jsPDF, docx, file-saver, qrcode |
| Grafovi | Highcharts |
| Ostalo | @faker-js/faker, react-easy-crop, @uiw/react-color |
| Kvaliteta koda | oxlint |
| Slike (poslužitelj) | PHP skripte u `public/backend/` |

### PawAlert v2 (u izradi)

| Područje | Alati |
|---|---|
| API | Laravel 13 (PHP 8.5), REST pod `/api/v1` |
| Baza | PostgreSQL 18 + PostGIS |
| Testovi i kvaliteta | Pest, Pint, oxlint |
| Okruženje | Docker Compose (api, web, db, mailpit, queue) |
| CI | GitHub Actions (stil, testovi, lint i build na svaki PR) |

Važne tehničke odluke opisane su u [`docs/decisions`](docs/decisions): [monorepo](docs/decisions/0001-monorepo.md) i [Laravel + Sanctum](docs/decisions/0002-laravel-sanctum.md).

## Pokretanje kroz Docker (v2)

Potreban je samo [Docker Desktop](https://www.docker.com/products/docker-desktop/), a PHP i Node nije potrebno instalirati.

```bash
git clone https://github.com/moritzanamaria/pawalert.git
cd pawalert
cp apps/api/.env.example apps/api/.env
docker compose run --rm api composer install
docker compose run --rm api php artisan key:generate
docker compose up -d --build
docker compose exec api php artisan migrate
```

Na Windowsu (PowerShell) umjesto `cp` koristi `Copy-Item`.

| Servis | Adresa |
|---|---|
| Frontend (Vite) | http://localhost:5173 |
| API health | http://localhost:8000/api/v1/health |
| Mailpit (lokalni e-mailovi) | http://localhost:8025 |
| PostgreSQL | localhost:5432 (korisnik i baza `pawalert`) |

Korisne naredbe:

```bash
docker compose exec api php artisan test       # testovi (Pest)
docker compose exec api vendor/bin/pint        # stil PHP koda
docker compose logs -f web                     # logovi frontenda
docker compose down                            # zaustavi sve
```

## Pokretanje samo frontenda (bez Dockera)

### Preduvjeti

- Node.js 20 ili noviji, npm
- Firebase projekt s Firestore bazom (ako se koristi izvor `firebase`)
- PHP (samo za lokalni upload slika)

### Instalacija

```bash
git clone https://github.com/moritzanamaria/pawalert.git
cd pawalert/apps/web
npm install
```

### Varijable okoline

U mapi apps/web napravi datoteku `.env` (ona se **ne** commita):

```env
VITE_FIREBASE_API_KEY=
VITE_FIREBASE_AUTH_DOMAIN=
VITE_FIREBASE_PROJECT_ID=
VITE_FIREBASE_STORAGE_BUCKET=
VITE_FIREBASE_MESSAGING_SENDER_ID=
VITE_FIREBASE_APP_ID=
```

### Izvor podataka

U `apps/web/src/constants.js` odabire se gdje se podaci spremaju:

```js
// localStorage   memorija   firebase
export const DATA_SOURCE = 'firebase'
```

Za izvore `memorija` i `localStorage` Firebase nije potreban, pa je to najbrži način za isprobavanje aplikacije.

### Skripte

Sve naredbe pokreću se u mapi `apps/web`.

```bash
npm run dev       # razvojni poslužitelj (http://localhost:5173)
npm run build     # produkcijski build u dist/
npm run preview   # pregled builda
npm run lint      # oxlint
```

### Upload slika lokalno

Slike se spremaju preko PHP skripti (`spremiSliku.php`, `spremiSlikuFile.php`). U razvoju aplikacija ih zove na `http://localhost:8000/backend`, pa u drugom terminalu u mapi `apps/web`, pokreni:

```bash
php -S localhost:8000 -t public
```

## Struktura projekta

```
apps/
  api/        Laravel API (v2)
  web/        React aplikacija
docker/       Dockerfile za API
docs/
  decisions/  ADR zapisi (tehničke odluke)
  screenshots/
.github/      CI workflow i predlošci za Issue i PR
docker-compose.yml
```

### Frontend (`apps/web`)

Sve putanje su unutar mape apps/web/.

```
src/
  App.jsx            rute (javne, za prijavljene i za admina)
  main.jsx           BrowserRouter > LoadingProvider > ModalProvider > AuthProvider > App
  constants.js       nazivi ruta, izvor podataka, prefiksi za localStorage, URL slika
  components/        Navbar, Sidebar, MapView, TragoviMapa, LokacijaPicker, BrandMark,
                     LoadingSpinner, PotvrdaModal, konteksti (Auth, Loading, Modal)...
  hooks/             useAuth, useLoading, useModal
  pages/             Home, Katalog, DetaljiSlucaja, NadzornaPloca, MojProfil,
                     GeneriranjePodataka, login/, registracija/, prijave/, tragovi/,
                     tipovi_vrste/, oznake/, operateri/
  services/          po entitetu: XService (fasada) + Memorija / LocalStorage / FireBase
  schemas/           Zod sheme za validaciju formi
  utils/             PDF letak, Word i XML izvoz, filteri, karta, obrada slika
  styles/            SCSS: _varijable.scss + partiali, uključeni u main.scss
public/
  backend/           PHP skripte za spremanje slika
  fonts/             fontovi za PDF letak
```

### Servisni sloj

Svaki entitet (prijave, tragovi, tipovi, vrste, oznake, operateri) ima fasadu koja prema `DATA_SOURCE` odabire implementaciju. Komponente zato ne ovise o tome gdje su podaci spremljeni. Sve implementacije imaju iste funkcije: `get`, `getBySifra`, `dodaj`, `promijeni` i `obrisi`, a operateri još `prijava` i `promijeniLozinku`.

## Autorica

**Anamaria Moritz**: [github.com/moritzanamaria](https://github.com/moritzanamaria)

Projekt je izrađen u sklopu tečaja *Frontend developer* u [Edunovi](https://edunova.hr/).
