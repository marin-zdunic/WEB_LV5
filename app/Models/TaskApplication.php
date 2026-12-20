<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * TaskApplication – prijava jednog studenta na jedan rad.
 * Odgovara tablici `task_applications`.
 *
 * Jedan redak = "student X se prijavio na rad Y s prioritetom P (1-5)".
 */
class TaskApplication extends Model
{
    public const STATUS_PENDING = 'pending';    // prijava čeka odluku nastavnika
    public const STATUS_ACCEPTED = 'accepted';  // nastavnik je prihvatio studenta

    /** BONUS: student smije imati najviše 5 prijava (prioriteti 1..5). */
    public const MAX_PER_STUDENT = 5;

    /**
     * Masovno se smiju puniti samo task_id i priority.
     * student_id dolazi iz veze $user->applications()->create(...),
     * a status mijenja samo kod nastavnika (accept) – korisnik ga ne može poslati formom.
     */
    protected $fillable = [
        'task_id',
        'priority',
    ];

    /** Rad na koji se student prijavio. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** Student koji se prijavio (student_id -> users.id). */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}
