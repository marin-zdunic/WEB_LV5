<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Task – jedan završni ili diplomski rad koji je zadao nastavnik.
 * Odgovara tablici `tasks` (Laravel sam izvede ime tablice iz imena klase).
 */
class Task extends Model
{
    /** Dopuštene vrijednosti za tip studija (spremaju se u stupac tip_studija). */
    public const STUDY_TYPES = ['strucni', 'preddiplomski', 'diplomski'];

    /**
     * Polja koja se smiju masovno puniti iz forme.
     * teacher_id NIJE ovdje – postavlja se automatski kroz vezu
     * $user->tasks()->create(...), pa ga korisnik ne može lažirati.
     */
    protected $fillable = [
        'naziv',        // naziv rada (hrvatski)
        'naziv_en',     // naziv rada na engleskom
        'zadatak',      // opis zadatka rada
        'tip_studija',  // strucni | preddiplomski | diplomski
    ];

    /** Nastavnik koji je zadao rad (task.teacher_id -> users.id). */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /** Sve prijave studenata na ovaj rad. */
    public function applications(): HasMany
    {
        return $this->hasMany(TaskApplication::class);
    }

    /**
     * Naziv rada na jeziku koji je trenutno aktivan na stranici.
     * app()->getLocale() vraća 'hr' ili 'en' (postavlja ga middleware SetLocale).
     * Tako student vidi hrvatski naziv na hrvatskoj, a engleski na engleskoj stranici.
     */
    public function localizedName(): string
    {
        return app()->getLocale() === 'en' ? $this->naziv_en : $this->naziv;
    }

    /** Je li na rad već prihvaćen neki student? (Tada se više nitko ne može prijaviti.) */
    public function isTaken(): bool
    {
        return $this->applications()
            ->where('status', TaskApplication::STATUS_ACCEPTED)
            ->exists();
    }
}
