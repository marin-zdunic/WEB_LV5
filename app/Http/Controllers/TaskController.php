<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * TaskController – SAMO ZA NASTAVNIKA: popis, dodavanje i brisanje vlastitih radova.
 * (Zaštitu "samo nastavnik" radi CheckRole:nastavnik na rutama.)
 */
class TaskController extends Controller
{
    /** Popis radova koje je zadao prijavljeni nastavnik. */
    public function index(Request $request): View
    {
        // $request->user()->tasks() = veza iz User.php -> samo radovi OVOG nastavnika.
        // withCount('applications') doda svakom radu polje applications_count
        // (broj prijava) bez dodatnog upita po svakom retku.
        $tasks = $request->user()
            ->tasks()
            ->withCount('applications')
            ->latest() // najnoviji prvi
            ->get();

        return view('teacher.tasks.index', ['tasks' => $tasks]);
    }

    /** Prikaži formu za dodavanje novog rada. */
    public function create(): View
    {
        return view('teacher.tasks.create', ['studyTypes' => Task::STUDY_TYPES]);
    }

    /** Obradi formu: validiraj i spremi novi rad. */
    public function store(Request $request): RedirectResponse
    {
        // validate() provjeri podatke; ako nešto ne valja, Laravel sam vrati korisnika
        // na formu s porukama o greškama i starim unosom (old()). Kod ispod se tada ne izvrši.
        $data = $request->validate([
            'naziv'       => ['required', 'string', 'max:255'],
            'naziv_en'    => ['required', 'string', 'max:255'],
            'zadatak'     => ['required', 'string'],
            'tip_studija' => ['required', Rule::in(Task::STUDY_TYPES)],
        ]);

        // Kroz vezu tasks()->create() Laravel sam upiše teacher_id = id prijavljenog nastavnika.
        $request->user()->tasks()->create($data);

        return redirect()
            ->route('teacher.tasks.index')
            ->with('status', __('messages.flash.task_created'));
    }

    /** Obriši rad (samo vlastiti). */
    public function destroy(Request $request, Task $task): RedirectResponse
    {
        // Nastavnik smije brisati samo SVOJE radove (inače bi mogao obrisati tuđe
        // upisivanjem ID-a u URL). (int) jer neke baze vrate ID kao tekst.
        abort_unless((int) $task->teacher_id === (int) $request->user()->id, 403);

        $task->delete(); // prijave na rad brišu se same (cascadeOnDelete u migraciji)

        return redirect()
            ->route('teacher.tasks.index')
            ->with('status', __('messages.flash.task_deleted'));
    }
}
