{{--
    student/tasks/index.blade.php – STUDENT: popis radova na koje se može prijaviti.
    Podaci (StudentTaskController@index):
      $tasks          radovi koji su slobodni i na koje se student još nije prijavio
      $freePriorities prioriteti (1-5) koje student još nije iskoristio
      $hasAccepted    je li student već prihvaćen na neki rad
    Naziv rada se prikazuje na aktivnom jeziku preko $task->localizedName() (HR -> naziv, EN -> naziv_en).
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.student.available_title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            @if ($hasAccepted)
                <div class="mb-4 rounded-md bg-blue-100 px-4 py-3 text-blue-800">
                    {{ __('messages.student.already_accepted') }}
                </div>
            @endif

            @forelse ($tasks as $task)
                <div class="mb-4 bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold">{{ $task->localizedName() }}</h3>
                    <p class="text-sm text-gray-500 mb-2">
                        {{ __('messages.study_types.' . $task->tip_studija) }}
                        · {{ __('messages.student.teacher') }}: {{ $task->teacher->name }}
                    </p>
                    {{-- nl2br(e(...)) = sigurno ispiši tekst i zadrži prijelome redaka --}}
                    <p class="mb-4">{!! nl2br(e($task->zadatak)) !!}</p>

                    {{-- Forma za prijavu prikazuje se samo ako student nije prihvaćen i ima slobodan prioritet --}}
                    @if (! $hasAccepted)
                        @if (count($freePriorities) > 0)
                            <form method="POST" action="{{ route('student.tasks.apply', $task) }}" class="flex flex-wrap items-center gap-2">
                                @csrf
                                <label for="priority-{{ $task->id }}" class="text-sm">{{ __('messages.student.priority') }}:</label>
                                <select id="priority-{{ $task->id }}" name="priority"
                                        class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 text-sm">
                                    @foreach ($freePriorities as $p)
                                        <option value="{{ $p }}">{{ $p }}</option>
                                    @endforeach
                                </select>
                                <button type="submit"
                                        class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-500">
                                    {{ __('messages.student.apply') }}
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-gray-500">{{ __('messages.student.no_free_priority') }}</p>
                        @endif
                    @endif
                </div>
            @empty
                <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                    {{ __('messages.student.empty') }}
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
