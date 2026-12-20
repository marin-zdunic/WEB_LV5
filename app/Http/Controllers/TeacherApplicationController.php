<?php

namespace App\Http\Controllers;

use App\Models\TaskApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * TeacherApplicationController – SAMO ZA NASTAVNIKA: stranica "prijave".
 * Nastavnik vidi studente koji su se prijavili na njegove radove i može
 * prihvatiti jednog od njih.
 */
class TeacherApplicationController extends Controller
{
    /** Popis radova nastavnika, a uz svaki rad studenti koji su se prijavili. */
    public function index(Request $request): View
    {
        $tasks = $request->user()
            ->tasks()
            // Eager loading: odjednom učitaj prijave (poredane po prioritetu)
            // i studente, umjesto jednog upita po svakoj prijavi (problem "N+1").
            ->with(['applications' => function ($query) {
                $query->with('student')->orderBy('priority');
            }])
            ->latest()
            ->get();

        return view('teacher.applications.index', ['tasks' => $tasks]);
    }

    /**
     * Prihvati prijavu (studenta) na rad.
     * `TaskApplication $application` = Laravel pronađe prijavu po ID-u iz URL-a.
     */
    public function accept(Request $request, TaskApplication $application): RedirectResponse
    {
        $task = $application->task;

        // 1) Sigurnost: nastavnik smije odlučivati samo o prijavama na SVOJE radove.
        abort_unless((int) $task->teacher_id === (int) $request->user()->id, 403);

        // 2) BONUS: prihvatiti se može samo student kojem je ovaj rad prioritet 1.
        if ((int) $application->priority !== 1) {
            return back()->with('error', __('messages.errors.not_priority_1'));
        }

        // 3) Rad može imati samo jednog prihvaćenog studenta.
        if ($task->isTaken()) {
            return back()->with('error', __('messages.errors.task_taken'));
        }

        // 4) Student ne može biti prihvaćen na dva rada.
        $studentAlreadyAccepted = TaskApplication::where('student_id', $application->student_id)
            ->where('status', TaskApplication::STATUS_ACCEPTED)
            ->exists();

        if ($studentAlreadyAccepted) {
            return back()->with('error', __('messages.errors.student_has_accepted'));
        }

        // Sve provjere prošle -> prihvati. Status mijenjamo ručno (nije u $fillable).
        $application->status = TaskApplication::STATUS_ACCEPTED;
        $application->save();

        return back()->with('status', __('messages.flash.accepted', [
            'student' => $application->student->name,
        ]));
    }
}
