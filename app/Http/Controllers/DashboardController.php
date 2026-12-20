<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * DashboardController – "početna" nakon prijave.
 *
 * Breeze nakon prijave/registracije šalje korisnika na rutu 'dashboard'.
 * Umjesto prazne nadzorne ploče, ovdje korisnika preusmjerimo na stranicu
 * koja ima smisla za njegovu ulogu.
 *
 * __invoke = kontroler s jednom akcijom (ruta ga poziva bez imena metode).
 */
class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        // match je poput switch-a, ali vraća vrijednost.
        return match ($request->user()->role) {
            User::ROLE_ADMIN => redirect()->route('admin.users.index'),
            User::ROLE_TEACHER => redirect()->route('teacher.tasks.index'),
            default => redirect()->route('student.tasks.index'), // student (i sve nepoznato)
        };
    }
}
