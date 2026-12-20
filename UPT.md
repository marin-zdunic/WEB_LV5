# LV 5

## 1. Postavljanje projekta 

Sve naredbe izvodite u VS Code terminalu (**Ctrl + `**).

### Korak 1 – nova Laravel instalacija u direktoriju `radovi`
```bash
composer create-project laravel/laravel radovi
cd radovi
```
Zadatak traži da se instalacija zove **radovi** – zato je to ime direktorija.

### Korak 2 – autentifikacija (registracija i prijava) pomoću Breezea
Isto kao na vježbi 3:
```bash
composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
```
Breeze nam daje gotovu registraciju, prijavu, odjavu i profil. Pitanja koja postavi (dark mode, testovi) možete ostaviti na zadanom.

> ⚠️ Breeze **prepiše** `routes/web.php`. Zato se datoteke iz ovog paketa kopiraju **tek nakon** ovog koraka.

### Korak 3 – kopiranje mojih datoteka
Otvorite mapu `datoteke/` iz ovog paketa i **njezin sadržaj** (mape `app`, `database`, `lang`, `resources`, `routes`) povucite u korijen projekta `radovi`. Kad VS Code/Windows pita za spajanje mapa i zamjenu datoteka, odaberite **Replace / Zamijeni**.

Zamijenit će se samo ove 3 postojeće datoteke (sve ostalo su nove):
- `app/Models/User.php`
- `routes/web.php`
- `database/seeders/DatabaseSeeder.php`

> Ako koristite **Laravel 10 ili stariji**: u `User.php` zamijenite metodu `casts()` svojstvom `protected $casts = ['email_verified_at' => 'datetime', 'password' => 'hashed'];`. Za Laravel 11/12/13 ništa ne mijenjate.

### Korak 4 – baza podataka
Laravel 11+ po zadanom koristi **SQLite** (datoteka `database/database.sqlite`), pa ništa ne morate konfigurirati:
```bash
php artisan migrate:fresh --seed
```
- `migrate:fresh` obriše sve tablice i izvede sve migracije ispočetka (uključujući 3 naše).
- `--seed` pokrene `DatabaseSeeder` koji napravi testne korisnike i 3 primjera rada.
- Ako pita "database does not exist, create it?" odgovorite **yes**.
- Ako koristite MySQL (XAMPP), prvo u `.env` postavite `DB_CONNECTION=mysql`, `DB_DATABASE=radovi` itd. i napravite praznu bazu `radovi`.

### Korak 5 – pokretanje (trebaju vam DVA terminala)
```bash
# terminal 1 – poslužitelj aplikacije
php artisan serve

# terminal 2 – Vite (kompilira CSS/Tailwind)
npm run dev
```
Otvorite **http://127.0.0.1:8000**.

Testni korisnici (lozinka svima: `password`):

| E-pošta | Uloga |
|---|---|
| admin@radovi.test | admin |
| nastavnik@radovi.test | nastavnik |
| student1@radovi.test | student |
| student2@radovi.test | student |

---

## 2. Kako testirati da sve radi (preporučeni redoslijed)

1. **Registracija:** odjavite se → *Register* → napravite novog korisnika. Postaje **student** (to je zadana uloga). http://localhost:8000/register
2. **Admin mijenja uloge:** prijavite se kao `admin@radovi.test` → stranica *Korisnici* → novom korisniku promijenite ulogu u *Nastavnik* → *Spremi*. Primijetite da admin ne može mijenjati vlastitu ulogu.
3. **Nastavnik dodaje rad:** prijava kao nastavnik → *Dodaj rad* → ispunite naziv, naziv na engleskom, zadatak, tip studija. Prebacite jezik s **HR | EN** u izborniku – cijela stranica mijenja jezik.
4. **Student se prijavljuje:** prijava kao `student1` → *Dostupni radovi* → odaberite prioritet i *Prijavi se*. Pokušajte isti prioritet za drugi rad (greška) i 6. prijavu (nije moguća – ima samo 5 prioriteta).
5. **Nastavnik prihvaća:** prijava kao nastavnik → *Prijave studenata*. Gumb *Prihvati* postoji samo kod prijava s **prioritetom 1** (BONUS). Nakon prihvaćanja, rad nestaje s popisa dostupnih radova ostalim studentima.
6. **Zaštita:** prijavljeni kao student upišite ručno `/admin/users` → **403 Forbidden**.

---

## 3. Kako sve radi – što se događa korak po korak

### 3.1 Put jednog zahtjeva (request)
Primjer: student otvara *Dostupni radovi* (`GET /student/tasks`).

1. **Preglednik** šalje zahtjev na `/student/tasks`.
2. **`routes/web.php`** pronalazi odgovarajuću rutu i prije kontrolera provodi middleware redom:
   - `SetLocale` – iz sesije pročita jezik (HR/EN) i postavi ga,
   - `auth` – provjeri je li korisnik prijavljen (ako nije → preusmjeri na `/login`),
   - `CheckRole:student` – provjeri je li uloga `student` (ako nije → **403**).
3. **`StudentTaskController@index`** dohvaća iz baze samo slobodne radove na koje se student još nije prijavio.
4. Kontroler vraća **pogled** `student/tasks/index.blade.php` i predaje mu podatke.
5. **Blade** ispiše HTML; tekstovi dolaze iz `__('messages....')` u trenutnom jeziku.
6. HTML se vraća pregledniku.

### 3.2 Registracija i uloge
- Registraciju radi **Breeze** (`RegisteredUserController`) – on ne zna za uloge.
- Stupac `users.role` ima `default('student')` (migracija `add_role_to_users_table`), pa je svaki novi korisnik student.
- `role` **nije u `$fillable`** u `User.php` – korisnik ne može u formi poslati `role=admin` i postati admin. Ulogu postavlja samo `UserController@updateRole`, zaštićen s `CheckRole:admin`.
- Prvi admin dolazi iz **seedera** (netko mora biti admin da bi mogao dijeliti uloge).

### 3.3 Višejezičnost (hrvatski / engleski)
1. Svi tekstovi u pogledima pišu se kao `__('messages.menu.users')`, ne kao čvrst tekst.
2. Prijevodi su u `lang/hr/messages.php` i `lang/en/messages.php` (isti ključevi, različit tekst).
3. Klik na **EN** → `GET /locale/en` → `LocaleController` spremi `'en'` u **sesiju** i vrati vas natrag.
4. Pri svakom sljedećem zahtjevu `SetLocale` pročita sesiju i pozove `App::setLocale('en')`.
5. Od tada `__()` uzima tekst iz `lang/en/...`.
6. Naziv rada ima **dvije kolone** (`naziv`, `naziv_en`); `Task::localizedName()` vraća onaj koji odgovara trenutnom jeziku.

### 3.4 Baza podataka (3 migracije)
| Migracija | Što radi |
|---|---|
| `add_role_to_users_table` | dodaje stupac `role` u `users` |
| `create_tasks_table` | tablica radova: `teacher_id`, `naziv`, `naziv_en`, `zadatak`, `tip_studija` |
| `create_task_applications_table` | prijave: `task_id`, `student_id`, `priority`, `status` |

Veze: nastavnik ima **mnogo** radova (`User::tasks()`), rad ima **mnogo** prijava (`Task::applications()`), student ima **mnogo** prijava (`User::applications()`).

### 3.5 BONUS – prioriteti
- Student može imati **najviše 5 prijava**, svaka s **različitim prioritetom 1–5** (padajući izbornik nudi samo slobodne prioritete).
- Pravila se provjeravaju na **dva mjesta**: u `StudentTaskController@apply` (lijepe poruke) i u bazi kroz `unique(['student_id','priority'])` (jamstvo i kad bi kod zakazao).
- Nastavnik može prihvatiti samo prijavu s **prioritetom 1** (`TeacherApplicationController@accept` + gumb se u pogledu ni ne prikazuje za ostale).
- Dodatna pravila: jedan rad = jedan prihvaćeni student; jedan student = jedan prihvaćeni rad.

---

## 4. Pregled datoteka

| Datoteka | Uloga |
|---|---|
| `database/migrations/*` | struktura baze |
| `app/Models/User.php` | korisnik + uloge + veze |
| `app/Models/Task.php` | rad (`localizedName()`, `isTaken()`) |
| `app/Models/TaskApplication.php` | prijava (prioritet, status) |
| `app/Http/Middleware/CheckRole.php` | propušta samo zadane uloge |
| `app/Http/Middleware/SetLocale.php` | postavlja jezik iz sesije |
| `app/Http/Controllers/LocaleController.php` | promjena jezika |
| `app/Http/Controllers/DashboardController.php` | preusmjerava po ulozi nakon prijave |
| `app/Http/Controllers/UserController.php` | admin: popis korisnika, promjena uloge |
| `app/Http/Controllers/TaskController.php` | nastavnik: radovi (popis, dodaj, obriši) |
| `app/Http/Controllers/TeacherApplicationController.php` | nastavnik: prijave i prihvaćanje |
| `app/Http/Controllers/StudentTaskController.php` | student: popis radova, prijava, moje prijave |
| `routes/web.php` | sve rute i njihova zaštita |
| `resources/views/...` | Blade stranice (`partials/menu.blade.php` = zajednički izbornik) |
| `lang/hr/messages.php`, `lang/en/messages.php` | prijevodi |
| `database/seeders/DatabaseSeeder.php` | testni korisnici i radovi |

---

## 5. Moguća pitanja na usmenom (kratki odgovori)

- **Što je middleware?** Sloj kroz koji zahtjev prolazi prije kontrolera; ovdje `auth`, `CheckRole`, `SetLocale`.
- **Zašto `role` nije u `$fillable`?** Da korisnik ne može sam sebi dodijeliti ulogu slanjem dodatnog polja (mass assignment).
- **Što je migracija?** Verzionirani opis promjene strukture baze (`up()` primijeni, `down()` poništi).
- **Kako radi `__()`?** Pogleda aktivni jezik i vrati tekst iz `lang/<jezik>/<datoteka>.php`.
- **Zašto se jezik sprema u sesiju?** HTTP nema pamćenje; sesija je pamti između zahtjeva.
- **Što je route model binding?** `User $user` u metodi kontrolera – Laravel sam dohvati zapis po ID-u iz URL-a.
- **Zašto `@csrf`?** Zaštita od CSRF napada; bez tokena Laravel odbija POST/PATCH/DELETE (greška 419).
- **Što je eager loading (`with`)?** Učitavanje veza jednim upitom umjesto jednog po retku (izbjegava "N+1" problem).

---

## 6. Moguće greške i rješenja

| Problem | Rješenje |
|---|---|
| Stranica bez stilova / "Vite manifest not found" | Pokrenite `npm run dev` (ili jednom `npm run build`). |
| `Class "App\Http\Controllers\ProfileController" not found` | Niste prije kopiranja pokrenuli `php artisan breeze:install blade`. |
| `Route [dashboard] not defined` | `routes/web.php` nije zamijenjen mojom verzijom. |
| `Unknown column 'role'` | Pokrenite `php artisan migrate:fresh --seed`. |
| Promjena jezika se ne vidi | Provjerite da je `routes/web.php` zamijenjen (SetLocale je u njemu); `php artisan optimize:clear`. |
| Nakon izmjena pogleda nema promjene | `php artisan view:clear` |

**Napomena uz zadatak 3:** "stranicu za dodavanje radova na engleskom i hrvatskom jeziku" riješio sam tako da je cijela stranica (naslovi, oznake, gumbi, poruke) dostupna na oba jezika preko prekidača **HR | EN**, a svaki rad sprema naziv na hrvatskom i engleskom. Ako je profesor mislio drugačije, javite mi pa prilagodim.
