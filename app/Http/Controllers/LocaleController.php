<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use Illuminate\Http\RedirectResponse;

/**
 * LocaleController – promjena jezika (HR / EN).
 *
 * Tok: korisnik klikne na "EN" u izborniku -> otvori se GET /locale/en ->
 * ovdje spremimo 'en' u sesiju -> vratimo korisnika na stranicu na kojoj je bio ->
 * middleware SetLocale na idućem zahtjevu pročita sesiju i prebaci jezik.
 */
class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        // Samo 'hr' i 'en' su dopušteni; za sve drugo vrati 404 (stranica ne postoji).
        abort_unless(in_array($locale, SetLocale::SUPPORTED, true), 404);

        // session([...]) sprema vrijednost u sesiju korisnika (traje dok se ne odjavi/istekne).
        session(['locale' => $locale]);

        // back() = vrati korisnika na prethodnu stranicu.
        return redirect()->back();
    }
}
