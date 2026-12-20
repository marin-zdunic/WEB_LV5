<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migracija 3/3: tablica `task_applications` – prijave studenata na radove.
 *
 * Ovo je tzv. "poveznica" (pivot) između studenata i radova (veza više-na-više),
 * ali s dodatnim podacima: prioritet i status.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_applications', function (Blueprint $table) {
            $table->id();

            // Na koji se rad student prijavio. Ako se rad obriše, brišu se i prijave.
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();

            // Koji student se prijavio (strani ključ na users.id).
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();

            // BONUS: prioritet 1-5 (1 = najželjeniji rad).
            $table->unsignedTinyInteger('priority');

            // 'pending' (čeka) ili 'accepted' (prihvaćen).
            $table->string('status')->default('pending');

            $table->timestamps();

            // Student se na isti rad može prijaviti samo jednom.
            $table->unique(['task_id', 'student_id']);

            // Student ne može dva različita rada staviti na isti prioritet
            // (npr. dva rada s prioritetom 1). Zajedno s ograničenjem 1-5
            // to znači: najviše 5 prijava po studentu.
            // Ovo je "pojas i naramenice" – baza jamči pravilo čak i ako kod zakaže.
            $table->unique(['student_id', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_applications');
    }
};
