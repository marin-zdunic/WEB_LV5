<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * CheckRole – middleware koji propušta samo korisnike s određenom ulogom.
 *
 * Što je middleware?
 *   To je "čuvar na vratima" rute: svaki zahtjev (request) prvo prođe kroz
 *   middleware, a tek onda stiže do kontrolera. Ako middleware kaže "ne",
 *   kontroler se uopće ne pokrene.
 *
 * Kako se koristi (vidi routes/web.php):
 *   Route::middleware(CheckRole::class . ':admin')          -> samo admin
 *   Route::middleware(CheckRole::class . ':nastavnik')      -> samo nastavnik
 *   Route::middleware(CheckRole::class . ':admin,nastavnik') -> admin ILI nastavnik
 *
 * Sve što dolazi iza dvotočke u rutama stiže ovdje kao parametri ...$roles.
 *
 * Napomena: koristimo ime klase direktno u ruti, pa NE moramo ništa
 * registrirati u bootstrap/app.php (Laravel 11+) ni u Kernel.php (Laravel <= 10).
 */
class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // $request->user() vraća prijavljenog korisnika (ili null ako nitko nije prijavljen).
        $user = $request->user();

        // Ako nema korisnika ili njegova uloga nije među dopuštenima -> HTTP 403 (zabranjeno).
        // in_array(..., true) = stroga usporedba (usporedi i tip, ne samo vrijednost).
        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Nemate ovlasti za pristup ovoj stranici.');
        }

        // Sve je u redu -> pusti zahtjev dalje prema kontroleru.
        return $next($request);
    }
}
