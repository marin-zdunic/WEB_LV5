{{--
    teacher/applications/index.blade.php – NASTAVNIK: stranica "prijave".
    Za svaki rad nastavnika prikazuje studente koji su se prijavili i gumb "Prihvati".
    Podatak: $tasks; svaki $task ima učitane $task->applications (poredane po prioritetu)
    i na svakoj prijavi $application->student (vidi TeacherApplicationController@index).
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.teacher_apps.title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            @forelse ($tasks as $task)
                @php
                    // Je li na ovaj rad već prihvaćen neki student? firstWhere traži u već učitanoj kolekciji
                    // (bez novog upita u bazu). Vraća prijavu ili null.
                    $acceptedApp = $task->applications->firstWhere('status', 'accepted');
                @endphp

                <div class="mb-6 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 overflow-x-auto">
                    <h3 class="text-lg font-semibold">{{ $task->naziv }}</h3>
                    <p class="text-sm text-gray-500 mb-3">
                        {{ $task->naziv_en }} · {{ __('messages.study_types.' . $task->tip_studija) }}
                    </p>

                    {{-- Ako je student već prihvaćen, istakni to --}}
                    @if ($acceptedApp)
                        <div class="mb-3 rounded-md bg-green-100 px-3 py-2 text-green-800">
                            {{ __('messages.teacher_apps.accepted_student') }}: <strong>{{ $acceptedApp->student->name }}</strong>
                        </div>
                    @endif

                    @if ($task->applications->isEmpty())
                        <p class="text-sm">{{ __('messages.teacher_apps.no_applications') }}</p>
                    @else
                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-gray-300 dark:border-gray-600">
                                    <th class="py-2 pr-4">{{ __('messages.teacher_apps.student') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.users.email') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.teacher_apps.priority') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.teacher_apps.status') }}</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($task->applications as $application)
                                    <tr class="border-b border-gray-200 dark:border-gray-700">
                                        <td class="py-2 pr-4">{{ $application->student->name }}</td>
                                        <td class="py-2 pr-4">{{ $application->student->email }}</td>
                                        <td class="py-2 pr-4">{{ $application->priority }}</td>
                                        <td class="py-2 pr-4">{{ __('messages.status.' . $application->status) }}</td>
                                        <td class="py-2">
                                            {{-- Gumb "Prihvati" samo ako: rad još nema prihvaćenog, prijava čeka i prioritet je 1 (BONUS) --}}
                                            @if (! $acceptedApp && $application->status === 'pending')
                                                @if ((int) $application->priority === 1)
                                                    <form method="POST" action="{{ route('teacher.applications.accept', $application) }}">
                                                        @csrf
                                                        <button type="submit"
                                                                class="rounded-md bg-green-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-green-500">
                                                            {{ __('messages.teacher_apps.accept') }}
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-500">{{ __('messages.teacher_apps.only_priority_1') }}</span>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                    {{ __('messages.tasks.empty') }}
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
