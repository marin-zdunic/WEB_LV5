# WEB_LV5 – Višejezični Laravel projekt "radovi"

Laboratorijska vježba 5 iz kolegija **Napredno Web programiranje** (FERIT Osijek).

Web aplikacija za prijavu na završne i diplomske radove, izrađena u **Laravelu** (Breeze, Blade). Aplikacija je **višejezična (hrvatski / engleski)**, a korisnici imaju tri uloge.

## Funkcionalnosti

| Uloga | Što može |
|---|---|
| **Student** (zadano za nove korisnike) | vidi radove na koje se može prijaviti, prijavljuje se s prioritetom (najviše 5 prijava, prioriteti 1–5), povlači prijave |
| **Nastavnik** | dodaje radove (naziv, naziv na engleskom, zadatak, tip studija), vidi studente koji su se prijavili i prihvaća jednog (samo prijavu s prioritetom 1) |
| **Admin** | jedini mijenja uloge korisnicima |

- Korisnici se sami registriraju (postaju studenti), a admin im dodjeljuje ulogu nastavnika/admina.
- Jezik se mijenja prekidačem **HR | EN** u izborniku.

---

## Što je potrebno na računalu

Provjerite verzije u terminalu:

| Alat | Provjera | Potrebno |
|---|---|---|
| PHP | `php -v` | 8.2 ili noviji |
| Composer | `composer -V` | 2.x |
| Node.js i npm | `node -v` i `npm -v` | Node 18 ili noviji |
| Git | `git --version` | bilo koja novija |

PHP mora imati uključena proširenja: `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` (u `php.ini` maknite `;` ispred pripadajućih `extension=...` redaka). Provjera: `php -m`.

---

## Pokretanje na novom računalu (korak po korak)

Sve naredbe izvode se u terminalu (Git Bash, PowerShell ili VS Code terminal).

### 1. Preuzimanje projekta
```bash
git clone https://github.com/<KORISNICKO_IME>/WEB_LV5.git
cd WEB_LV5
```
> Zamijenite `<KORISNICKO_IME>` svojim GitHub korisničkim imenom.

### 2. Instalacija PHP ovisnosti
```bash
composer install
```
Preuzima sve Laravelove pakete u mapu `vendor/` (ona se zbog veličine ne nalazi u repozitoriju).

### 3. Instalacija JavaScript ovisnosti
```bash
npm install
```
Preuzima pakete (Vite, Tailwind) u mapu `node_modules/`.

### 4. Datoteka `.env` (postavke aplikacije)
`.env` se **namjerno ne nalazi na GitHubu** (sadrži tajne postavke), pa se pravi iz predloška:

```bash
# Git Bash / Linux / macOS
cp .env.example .env

# Windows cmd
copy .env.example .env
```

Zatim generirajte ključ aplikacije (obavezno, inače nastaje greška "No application encryption key"):
```bash
php artisan key:generate
```

### 5. Baza podataka (SQLite – ne treba instalirati ništa)
Provjerite da u `.env` piše `DB_CONNECTION=sqlite`. Napravite praznu datoteku baze:

```bash
# Git Bash / Linux / macOS
touch database/database.sqlite

# Windows cmd
type nul > database\database.sqlite

# PowerShell
New-Item database\database.sqlite -ItemType File
```

Napravite tablice i ubacite testne podatke:
```bash
php artisan migrate:fresh --seed
```

> **Želite MySQL umjesto SQLitea?** U `.env` postavite `DB_CONNECTION=mysql`, `DB_HOST=127.0.0.1`, `DB_PORT=3306`, `DB_DATABASE=radovi`, `DB_USERNAME=root`, `DB_PASSWORD=` (prema svojoj instalaciji), napravite praznu bazu `radovi` pa pokrenite istu naredbu `php artisan migrate:fresh --seed`.

### 6. Pokretanje (trebaju dva terminala)
```bash
# Terminal 1 – poslužitelj aplikacije
php artisan serve

# Terminal 2 – Vite (stilovi i JavaScript)
npm run dev
```
Otvorite **http://127.0.0.1:8000** u pregledniku.

> Ako ne želite držati drugi terminal otvorenim, jednom pokrenite `npm run build` pa koristite samo `php artisan serve`.

---

## Testni korisnici

Seeder (korak 5) pravi sljedeće račune. **Lozinka za sve: `password`**

| E-pošta | Uloga |
|---|---|
| admin@radovi.test | admin |
| nastavnik@radovi.test | nastavnik |
| student1@radovi.test | student |
| student2@radovi.test | student |

Novu registraciju otvarate na **http://127.0.0.1:8000/register** (novi korisnik postaje student).

### Predloženi redoslijed isprobavanja
1. Prijava kao **admin** → *Korisnici* → nekome promijenite ulogu.
2. Prijava kao **nastavnik** → *Dodaj rad* → unesite rad (HR + EN naziv).
3. Prijava kao **student** → *Dostupni radovi* → prijavite se s prioritetom.
4. Prijava kao **nastavnik** → *Prijave studenata* → prihvatite studenta (samo prioritet 1).
5. Prebacite jezik s **HR | EN**.

---

## Struktura – što je napisano za ovu vježbu

| Datoteka / mapa | Opis |
|---|---|
| `database/migrations/*_add_role_to_users_table.php` | stupac `role` u tablici `users` |
| `database/migrations/*_create_tasks_table.php` | tablica radova |
| `database/migrations/*_create_task_applications_table.php` | tablica prijava (prioritet, status) |
| `database/seeders/DatabaseSeeder.php` | testni korisnici i radovi |
| `app/Models/` | `User`, `Task`, `TaskApplication` |
| `app/Http/Middleware/CheckRole.php` | ograničava pristup po ulozi |
| `app/Http/Middleware/SetLocale.php` | postavlja jezik (HR/EN) iz sesije |
| `app/Http/Controllers/` | `UserController`, `TaskController`, `TeacherApplicationController`, `StudentTaskController`, `LocaleController`, `DashboardController` |
| `routes/web.php` | sve rute i njihova zaštita |
| `resources/views/` | Blade stranice (`admin/`, `teacher/`, `student/`, `partials/`) |
| `lang/hr/messages.php`, `lang/en/messages.php` | prijevodi |

Kod je detaljno komentiran na hrvatskom.

---

## Najčešći problemi

| Problem | Rješenje |
|---|---|
| `No application encryption key has been generated` | `php artisan key:generate` |
| `Vite manifest not found` / stranica bez stilova | pokrenite `npm run dev` (ili jednom `npm run build`) |
| `could not find driver` | u `php.ini` uključite `extension=pdo_sqlite` i `extension=sqlite3`, pa ponovno pokrenite terminal |
| `Database file ... does not exist` | napravite praznu `database/database.sqlite` (korak 5) |
| `Unknown column 'role'` / nedostaju tablice | `php artisan migrate:fresh --seed` |
| `419 Page Expired` | osvježite stranicu; po potrebi `php artisan optimize:clear` |
| Promjene u `.env` se ne primjenjuju | `php artisan config:clear` |
| Port 8000 je zauzet | `php artisan serve --port=8001` |
| `composer install` javlja grešku o verziji PHP-a | ažurirajte PHP na 8.2+ |

> ⚠️ Testni računi i lozinka `password` služe samo za razvoj i učenje – ne koristiti na javnom poslužitelju.
