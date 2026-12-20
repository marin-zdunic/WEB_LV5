<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * User – korisnik aplikacije (ovaj model dolazi s Laravelom/Breezeom,
 * mi smo mu dodali ULOGU (role) i veze prema radovima i prijavama).
 *
 * ZAMIJENITE postojeću datoteku app/Models/User.php ovom.
 * (Ova verzija je za Laravel 11 / 12 / 13, gdje se $casts piše kao metoda casts().)
 */
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Imena uloga čuvamo kao konstante da ne pravimo tipfelere po kodu
    // (npr. 'nastavnik' vs 'nastavnk'). Svugdje koristimo User::ROLE_TEACHER itd.
    public const ROLE_ADMIN = 'admin';
    public const ROLE_TEACHER = 'nastavnik';
    public const ROLE_STUDENT = 'student';

    /** Popis svih uloga – koristi se za validaciju i padajući izbornik. */
    public const ROLES = [self::ROLE_ADMIN, self::ROLE_TEACHER, self::ROLE_STUDENT];

    /**
     * $fillable = polja koja se smiju puniti "masovno" (User::create([...])).
     *
     * VAŽNO: 'role' NAMJERNO NIJE ovdje! Da jest, zlonamjerni korisnik bi mogao
     * u registracijskoj formi poslati dodatno polje role=admin i postati admin.
     * Ulogu zato mijenjamo isključivo ručno ($user->role = '...') u kodu
     * kojeg štiti middleware CheckRole (stranica samo za admina).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /** Polja koja se nikad ne šalju u JSON-u / nizovima. */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** Pretvorbe tipova pri čitanju/pisanju iz baze. */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'hashed' = lozinka se automatski hashira pri spremanju.
            'password' => 'hashed',
        ];
    }

    // ---------- Pomoćne metode za provjeru uloge (koriste se u pogledima i kontrolerima) ----------

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    public function isStudent(): bool
    {
        return $this->role === self::ROLE_STUDENT;
    }

    // ---------- Veze (relationships) ----------

    /**
     * Radovi koje je ovaj korisnik (nastavnik) zadao.
     * Tablica tasks ima stupac teacher_id koji pokazuje na users.id.
     * Zato moramo eksplicitno navesti strani ključ 'teacher_id'
     * (Laravel bi inače pretpostavio 'user_id').
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'teacher_id');
    }

    /**
     * Prijave koje je ovaj korisnik (student) poslao.
     * Stupac task_applications.student_id pokazuje na users.id.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(TaskApplication::class, 'student_id');
    }
}
