<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * SetLocale – postavlja jezik aplikacije (hrvatski / engleski) za svaki zahtjev.
 *
 * Kako radi višejezičnost u Laravelu (korak po korak):
 *   1. Svi tekstovi u pogledima pišu se kao __('messages.nesto'), a ne kao čvrsti tekst.
 *   2. Prijevodi stoje u lang/hr/messages.php i lang/en/messages.php.
 *   3. Laravel ima "trenutni jezik" (locale). Funkcija __() gleda taj jezik i uzima
 *      tekst iz odgovarajuće datoteke.
 *   4. HTTP je "bez pamćenja" – svaki zahtjev je novi. Zato odabrani jezik
 *      spremamo u SESIJU (to radi LocaleController), a ovaj middleware ga
 *      na početku svakog zahtjeva pročita i postavi pomoću App::setLocale().
 *
 * Primijenjen je na CIJELU skupinu ruta u routes/web.php (uključujući
 * login/registraciju), pa ne trebamo ništa mijenjati u bootstrap/app.php.
 */
class SetLocale
{
    /** Jezici koje aplikacija podržava. Sve ostalo se ignorira (sigurnost). */
    public const SUPPORTED = ['hr', 'en'];

    /** Zadani jezik ako korisnik još nije ništa odabrao. */
    public const DEFAULT = 'hr';

    public function handle(Request $request, Closure $next): Response
    {
        // Pročitaj jezik iz sesije; ako ga nema, koristi zadani (hrvatski).
        $locale = $request->session()->get('locale', self::DEFAULT);

        // Provjeri da je vrijednost dopuštena prije nego je postaviš.
        if (in_array($locale, self::SUPPORTED, true)) {
            // Od ovog trenutka __() i sve ostalo koristi taj jezik (samo za ovaj zahtjev).
            App::setLocale($locale);
        }

        return $next($request);
    }
}
