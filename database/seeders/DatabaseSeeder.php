<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * DatabaseSeeder – puni bazu početnim (testnim) podacima.
 * Pokreće se s: php artisan migrate:fresh --seed
 *
 * Zašto nam treba? Korisnici se sami registriraju kao 'student', a samo admin
 * može mijenjati uloge – dakle netko MORA već biti admin. Taj prvi admin se
 * ne može napraviti kroz aplikaciju, pa ga stvaramo ovdje.
 *
 * Svi testni korisnici imaju lozinku: password
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->makeUser('Admin', 'admin@radovi.test', User::ROLE_ADMIN);
        $teacher = $this->makeUser('Nastavnik Test', 'nastavnik@radovi.test', User::ROLE_TEACHER);
        $this->makeUser('Student Prvi', 'student1@radovi.test', User::ROLE_STUDENT);
        $this->makeUser('Student Drugi', 'student2@radovi.test', User::ROLE_STUDENT);

        // Nekoliko primjera radova da se odmah vidi popis (kroz vezu -> teacher_id se upiše sam).
        $teacher->tasks()->create([
            'naziv' => 'Sustav za nadzor biljaka temeljen na ESP32',
            'naziv_en' => 'ESP32-based plant monitoring system',
            'zadatak' => 'Izraditi sustav s više ESP32 modula za praćenje vlage i temperature tla.',
            'tip_studija' => 'diplomski',
        ]);
        $teacher->tasks()->create([
            'naziv' => 'Web aplikacija za evidenciju završnih radova',
            'naziv_en' => 'Web application for thesis management',
            'zadatak' => 'Razviti web aplikaciju u Laravelu za prijavu i dodjelu završnih radova.',
            'tip_studija' => 'preddiplomski',
        ]);
        $teacher->tasks()->create([
            'naziv' => 'Mjerenje potrošnje energije mikrokontrolerom',
            'naziv_en' => 'Energy consumption measurement with a microcontroller',
            'zadatak' => 'Izraditi mjerni uređaj s prikazom potrošnje na LCD zaslonu.',
            'tip_studija' => 'strucni',
        ]);
    }

    /** Pomoćna metoda: napravi korisnika s određenom ulogom. */
    private function makeUser(string $name, string $email, string $role): User
    {
        // name/email/password smiju kroz konstruktor jer su u $fillable.
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
        ]);

        // role i email_verified_at nisu u $fillable pa ih postavljamo ručno.
        $user->role = $role;
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }
}
