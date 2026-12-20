{{--
    teacher/tasks/index.blade.php – NASTAVNIK: popis vlastitih radova.
    Podatak: $tasks (TaskController@index). Svaki rad ima i applications_count (broj prijava).
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.tasks.my_tasks_title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 overflow-x-auto">
                {{-- @forelse = petlja koja ima i @empty granu za slučaj praznog popisa --}}
                @forelse ($tasks as $task)
                    @if ($loop->first)
                        <table class="min-w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-gray-300 dark:border-gray-600">
                                    <th class="py-2 pr-4">{{ __('messages.tasks.naziv') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.tasks.naziv_en') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.tasks.study_type') }}</th>
                                    <th class="py-2 pr-4">{{ __('messages.tasks.applications_count') }}</th>
                                    <th class="py-2"></th>
                                </tr>
                            </thead>
                            <tbody>
                    @endif

                    <tr class="border-b border-gray-200 dark:border-gray-700 align-top">
                        <td class="py-2 pr-4">{{ $task->naziv }}</td>
                        <td class="py-2 pr-4">{{ $task->naziv_en }}</td>
                        <td class="py-2 pr-4">{{ __('messages.study_types.' . $task->tip_studija) }}</td>
                        <td class="py-2 pr-4">{{ $task->applications_count }}</td>
                        <td class="py-2">
                            {{-- Brisanje: DELETE zahtjev + potvrda u pregledniku. @js bezbjedno ubaci tekst u JavaScript. --}}
                            <form method="POST" action="{{ route('teacher.tasks.destroy', $task) }}"
                                  onsubmit="return confirm(@js(__('messages.tasks.confirm_delete')))">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">
                                    {{ __('messages.tasks.delete') }}
                                </button>
                            </form>
                        </td>
                    </tr>

                    @if ($loop->last)
                            </tbody>
                        </table>
                    @endif
                @empty
                    <p>{{ __('messages.tasks.empty') }}</p>
                @endforelse

                <div class="mt-6">
                    <a href="{{ route('teacher.tasks.create') }}"
                       class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        {{ __('messages.menu.add_task') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
