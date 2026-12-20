<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentTaskController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TeacherApplicationController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckRole;
use App\Http\Middleware\SetLocale;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute aplikacije "radovi"  (ZAMIJENITE postojeći routes/web.php ovim)
|--------------------------------------------------------------------------
| Ruta = veza "URL + HTTP metoda -> kontroler/metoda". Kad preglednik otvori
| npr. GET /teacher/tasks, Laravel pronađe odgovarajući redak ovdje i pozove
| TaskController@index.
|
| Slojevi zaštite (middleware) idu "iznutra prema van":
|   SetLocale        -> svi zahtjevi dobiju odabrani jezik (HR/EN)
|   auth             -> mora biti prijavljen (inače preusmjeri na /login)
|   CheckRole:<uloga>-> mora imati odgovarajuću ulogu (inače 403)
*/

// Vanjska skupina: SetLocale se primjenjuje na SVE rute ispod (i na Breeze login/registraciju).
Route::middleware(SetLocale::class)->group(function () {

    // Početna adresa vodi na /dashboard; gost će tamo biti preusmjeren na login.
    Route::redirect('/', '/dashboard');

    // Promjena jezika: /locale/hr ili /locale/en (dostupno svima, i gostima).
    Route::get('/locale/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

    // ---------- Sve ispod zahtijeva prijavu ----------
    Route::middleware('auth')->group(function () {

        // Preusmjeri korisnika na početnu stranicu njegove uloge.
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        // Profil (dolazi s Breezeom: promjena imena, e-pošte, lozinke, brisanje računa).
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ---------- ADMIN: upravljanje ulogama ----------
        // prefix('admin')  -> URL-ovi počinju s /admin/...
        // name('admin.')   -> imena ruta počinju s admin. (npr. admin.users.index)
        Route::middleware(CheckRole::class . ':' . User::ROLE_ADMIN)
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::get('/users', [UserController::class, 'index'])->name('users.index');
                // PATCH = djelomična izmjena postojećeg zapisa (mijenjamo samo ulogu).
                Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])->name('users.role');
            });

        // ---------- NASTAVNIK: radovi i prijave ----------
        Route::middleware(CheckRole::class . ':' . User::ROLE_TEACHER)
            ->prefix('teacher')
            ->name('teacher.')
            ->group(function () {
                Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
                Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
                Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
                Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

                // Stranica "prijave": studenti koji su se prijavili + prihvaćanje.
                Route::get('/applications', [TeacherApplicationController::class, 'index'])->name('applications.index');
                Route::post('/applications/{application}/accept', [TeacherApplicationController::class, 'accept'])->name('applications.accept');
            });

        // ---------- STUDENT: popis radova i prijave ----------
        Route::middleware(CheckRole::class . ':' . User::ROLE_STUDENT)
            ->prefix('student')
            ->name('student.')
            ->group(function () {
                Route::get('/tasks', [StudentTaskController::class, 'index'])->name('tasks.index');
                Route::post('/tasks/{task}/apply', [StudentTaskController::class, 'apply'])->name('tasks.apply');
                Route::get('/applications', [StudentTaskController::class, 'applications'])->name('applications.index');
                Route::delete('/applications/{application}', [StudentTaskController::class, 'destroy'])->name('applications.destroy');
            });
    });

    // Breezeove rute za registraciju, prijavu, odjavu, reset lozinke...
    // Uključene su UNUTAR grupe da i one dobiju SetLocale.
    require __DIR__ . '/auth.php';
});
