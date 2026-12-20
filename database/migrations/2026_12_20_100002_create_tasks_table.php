<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migracija 2/3: tablica `tasks` – završni i diplomski radovi koje zadaju nastavnici.
 * Zahtjev iz zadatka: naziv rada, naziv rada na engleskom, zadatak rada, tip studija.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id(); // primarni ključ (auto-increment)

            // Nastavnik koji je zadao rad. constrained('users') = strani ključ na users.id.
            // cascadeOnDelete = ako se nastavnik obriše, brišu se i njegovi radovi.
            $table->foreignId('teacher_id')->constrained('users')->cascadeOnDelete();

            $table->string('naziv');      // naziv rada (hrvatski)
            $table->string('naziv_en');   // naziv rada na engleskom
            $table->text('zadatak');      // zadatak rada (dulji tekst -> text)

            // Tip studija: 'strucni', 'preddiplomski' ili 'diplomski'
            // (dopuštene vrijednosti provjerava validacija u TaskController).
            $table->string('tip_studija');

            $table->timestamps(); // created_at i updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
