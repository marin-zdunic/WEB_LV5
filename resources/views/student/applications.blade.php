{{--
    student/applications.blade.php – STUDENT: moje prijave poredane po prioritetu.
    Podatak: $applications (StudentTaskController@applications); svaka ima ->task i ->task->teacher.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.student.my_apps_title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 overflow-x-auto">
                @if ($applications->isEmpty())
                    <p>{{ __('messages.student.my_apps_empty') }}</p>
                @else
                    <table class="min-w-full text-left text-sm">
                        <thead>
                            <tr class="border-b border-gray-300 dark:border-gray-600">
                                <th class="py-2 pr-4">{{ __('messages.student.priority') }}</th>
                                <th class="py-2 pr-4">{{ __('messages.student.task') }}</th>
                                <th class="py-2 pr-4">{{ __('messages.student.teacher') }}</th>
                                <th class="py-2 pr-4">{{ __('messages.teacher_apps.status') }}</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="py-2 pr-4">{{ $application->priority }}</td>
                                    <td class="py-2 pr-4">{{ $application->task->localizedName() }}</td>
                                    <td class="py-2 pr-4">{{ $application->task->teacher->name }}</td>
                                    <td class="py-2 pr-4">{{ __('messages.status.' . $application->status) }}</td>
                                    <td class="py-2">
                                        {{-- Povući se može samo prijava koja još čeka odluku --}}
                                        @if ($application->status === 'pending')
                                            <form method="POST" action="{{ route('student.applications.destroy', $application) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">
                                                    {{ __('messages.student.withdraw') }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
