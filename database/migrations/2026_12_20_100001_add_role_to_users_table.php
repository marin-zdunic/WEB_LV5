<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migracija 1/3: dodaje stupac `role` u POSTOJEĆU tablicu users.
 *
 * Što je migracija? PHP skripta koja opisuje promjenu strukture baze.
 *   up()   = što napraviti (php artisan migrate)
 *   down() = kako to poništiti (php artisan migrate:rollback)
 *
 * Svaki novi korisnik koji se sam registrira automatski dobije ulogu 'student'
 * (zbog default('student')). Admin ju kasnije može promijeniti.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Schema::table = mijenjamo postojeću tablicu (za novu bismo koristili Schema::create).
        Schema::table('users', function (Blueprint $table) {
            // Uloga je običan string: 'admin', 'nastavnik' ili 'student'.
            // (string umjesto enum-a jer je jednostavniji i radi jednako na SQLite/MySQL.)
            $table->string('role')->default('student')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
