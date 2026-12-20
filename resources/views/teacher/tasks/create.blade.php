{{--
    teacher/tasks/create.blade.php – NASTAVNIK: forma za dodavanje rada.
    Cijela stranica (naslovi, oznake, gumbi) je višejezična: tekstovi dolaze iz __('messages....'),
    pa nastavnik može formu koristiti na hrvatskom ili engleskom (prekidač HR | EN u izborniku).
    Sam rad ima oba naziva: hrvatski (naziv) i engleski (naziv_en).

    Podatak: $studyTypes (TaskController@create).
    Forma šalje POST na teacher.tasks.store -> TaskController@store.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.tasks.add_title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100">
                <form method="POST" action="{{ route('teacher.tasks.store') }}" class="space-y-5">
                    @csrf {{-- obavezni CSRF token --}}

                    {{-- Naziv rada (HR). old('naziv') vrati prethodni unos ako validacija padne. --}}
                    <div>
                        <label for="naziv" class="block text-sm font-medium">{{ __('messages.tasks.naziv') }}</label>
                        <input id="naziv" name="naziv" type="text" value="{{ old('naziv') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                        @error('naziv')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Naziv rada na engleskom --}}
                    <div>
                        <label for="naziv_en" class="block text-sm font-medium">{{ __('messages.tasks.naziv_en') }}</label>
                        <input id="naziv_en" name="naziv_en" type="text" value="{{ old('naziv_en') }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                        @error('naziv_en')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Zadatak rada --}}
                    <div>
                        <label for="zadatak" class="block text-sm font-medium">{{ __('messages.tasks.zadatak') }}</label>
                        <textarea id="zadatak" name="zadatak" rows="5" required
                                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900">{{ old('zadatak') }}</textarea>
                        @error('zadatak')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tip studija: stručni / preddiplomski / diplomski --}}
                    <div>
                        <label for="tip_studija" class="block text-sm font-medium">{{ __('messages.tasks.study_type') }}</label>
                        <select id="tip_studija" name="tip_studija" required
                                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900">
                            <option value="">{{ __('messages.tasks.choose_type') }}</option>
                            @foreach ($studyTypes as $type)
                                <option value="{{ $type }}" @selected(old('tip_studija') === $type)>
                                    {{ __('messages.study_types.' . $type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('tip_studija')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-500">
                        {{ __('messages.tasks.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
