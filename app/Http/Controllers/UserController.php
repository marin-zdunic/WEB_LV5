<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * UserController – SAMO ZA ADMINA: popis korisnika i promjena uloga.
 *
 * Zahtjev iz zadatka: "Jedino korisnik admin može mijenjati uloge korisnicima".
 * To jamči middleware CheckRole:admin na rutama (routes/web.php) – nastavnik ili
 * student koji ručno upiše URL dobiju 403.
 */
class UserController extends Controller
{
    /** Prikaži tablicu svih korisnika s padajućim izbornikom uloge. */
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::orderBy('name')->paginate(15), // 15 po stranici
            'roles' => User::ROLES,
        ]);
    }

    /**
     * Spremi novu ulogu korisnika.
     * `User $user` = Laravel sam pronađe korisnika po ID-u iz URL-a (route model binding).
     */
    public function updateRole(Request $request, User $user): RedirectResponse
    {
        // Admin ne smije promijeniti ulogu samom sebi – inače bi mogao
        // slučajno ostati bez ijednog admina i zaključati se iz sustava.
        if ($user->is($request->user())) {
            return back()->with('error', __('messages.flash.cannot_change_self'));
        }

        // Validacija: polje role mora postojati i biti jedna od dopuštenih uloga.
        // Rule::in(...) sprječava slanje izmišljenih uloga (npr. "superadmin").
        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        // Ulogu postavljamo ručno jer 'role' nije u $fillable (vidi User.php).
        $user->role = $data['role'];
        $user->save();

        return back()->with('status', __('messages.flash.role_updated', [
            'name' => $user->name,
            'role' => __('messages.roles.' . $user->role),
        ]));
    }
}
