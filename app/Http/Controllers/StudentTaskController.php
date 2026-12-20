<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * StudentTaskController – SAMO ZA STUDENTA:
 *   - popis radova na koje se može prijaviti,
 *   - prijava na rad s prioritetom (BONUS: najviše 5, svaki s različitim prioritetom 1-5),
 *   - pregled i povlačenje vlastitih prijava.
 */
class StudentTaskController extends Controller
{
    /** Popis radova na koje se student MOŽE prijaviti. */
    public function index(Request $request): View
    {
        $student = $request->user();

        // ID-evi radova na koje se ovaj student već prijavio (njih ne nudimo ponovno).
        $appliedTaskIds = $student->applications()->pluck('task_id');

        $tasks = Task::with('teacher')
            ->whereNotIn('id', $appliedTaskIds)            // nije se već prijavio
            ->whereDoesntHave('applications', function ($q) { // rad još nema prihvaćenog studenta
                $q->where('status', TaskApplication::STATUS_ACCEPTED);
            })
            ->latest()
            ->get();

        // Koje prioritete (1-5) je student već iskoristio, a koji su slobodni.
        $usedPriorities = $student->applications()->pluck('priority')->map(fn ($p) => (int) $p)->all();
        $freePriorities = array_values(array_diff(range(1, TaskApplication::MAX_PER_STUDENT), $usedPriorities));

        // Ako je student već prihvaćen na neki rad, ne treba se više prijavljivati.
        $hasAccepted = $student->applications()
            ->where('status', TaskApplication::STATUS_ACCEPTED)
            ->exists();

        return view('student.tasks.index', [
            'tasks' => $tasks,
            'freePriorities' => $freePriorities,
            'hasAccepted' => $hasAccepted,
        ]);
    }

    /** Prijavi studenta na rad s odabranim prioritetom. */
    public function apply(Request $request, Task $task): RedirectResponse
    {
        $student = $request->user();

        // Prioritet mora biti cijeli broj od 1 do 5.
        $data = $request->validate([
            'priority' => ['required', 'integer', 'between:1,' . TaskApplication::MAX_PER_STUDENT],
        ]);
        $priority = (int) $data['priority'];

        // --- Poslovna pravila (svako vraća korisnika natrag s porukom) ---

        // Već prihvaćen na neki rad -> nema potrebe za novim prijavama.
        if ($student->applications()->where('status', TaskApplication::STATUS_ACCEPTED)->exists()) {
            return back()->with('error', __('messages.errors.already_accepted'));
        }

        // Rad je u međuvremenu zauzet (netko drugi je prihvaćen).
        if ($task->isTaken()) {
            return back()->with('error', __('messages.errors.task_unavailable'));
        }

        // Već se prijavio na ovaj rad.
        if ($student->applications()->where('task_id', $task->id)->exists()) {
            return back()->with('error', __('messages.errors.already_applied'));
        }

        // BONUS: najviše 5 prijava.
        if ($student->applications()->count() >= TaskApplication::MAX_PER_STUDENT) {
            return back()->with('error', __('messages.errors.max_applications'));
        }

        // BONUS: taj prioritet je već dodijeljen drugom radu.
        if ($student->applications()->where('priority', $priority)->exists()) {
            return back()->with('error', __('messages.errors.priority_taken'));
        }

        // Sve je u redu -> spremi prijavu. Kroz vezu applications() Laravel sam
        // upiše student_id; status je 'pending' po zadanoj vrijednosti iz migracije.
        $student->applications()->create([
            'task_id' => $task->id,
            'priority' => $priority,
        ]);

        return redirect()
            ->route('student.applications.index')
            ->with('status', __('messages.flash.applied'));
    }

    /** Popis vlastitih prijava, poredan po prioritetu. */
    public function applications(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with('task.teacher') // učitaj rad i njegovog nastavnika odjednom
            ->orderBy('priority')
            ->get();

        return view('student.applications', ['applications' => $applications]);
    }

    /** Povuci (obriši) vlastitu prijavu koja još čeka odluku. */
    public function destroy(Request $request, TaskApplication $application): RedirectResponse
    {
        // Student smije povući samo SVOJE prijave.
        abort_unless((int) $application->student_id === (int) $request->user()->id, 403);

        // Prihvaćenu prijavu ne može povući (to bi poništilo odluku nastavnika).
        if ($application->status === TaskApplication::STATUS_ACCEPTED) {
            return back()->with('error', __('messages.errors.cannot_withdraw'));
        }

        $application->delete();

        return back()->with('status', __('messages.flash.withdrawn'));
    }
}
