{{--
    partials/menu.blade.php – zajednički izbornik + poruke, ubacuje se u svaku stranicu s
    @include('partials.menu').

    Radi dvije stvari:
      1) Prikaže linkove koji odgovaraju ULOZI prijavljenog korisnika
         (admin vidi korisnike, nastavnik svoje radove i prijave, student popis radova).
      2) Prikaže poruke: uspjeh (session 'status'), grešku (session 'error') i greške validacije ($errors).
         Kontroleri ih šalju s ->with('status', ...) / ->with('error', ...).

    Namjerno NE mijenjamo Breezeov layouts/navigation.blade.php (različit je po verzijama);
    ovaj izbornik je naš vlastiti, pa radi svugdje jednako.
--}}
@php
    $user = auth()->user();
    // CSS klase (Tailwind): jedna za običan link, jedna za aktivni link.
    $normal = 'px-3 py-2 rounded-md text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700';
    $active = 'px-3 py-2 rounded-md text-sm font-medium bg-indigo-600 text-white';
@endphp

<div class="mb-6 flex flex-wrap items-center justify-between gap-3">
    {{-- Lijevo: navigacija prema ulozi --}}
    <nav class="flex flex-wrap gap-2">
        @if ($user->isAdmin())
            {{-- request()->routeIs('...') je true ako je trenutna ruta ta -> označi link kao aktivan --}}
            <a href="{{ route('admin.users.index') }}"
               class="{{ request()->routeIs('admin.users.*') ? $active : $normal }}">
                {{ __('messages.menu.users') }}
            </a>
        @endif

        @if ($user->isTeacher())
            <a href="{{ route('teacher.tasks.index') }}"
               class="{{ request()->routeIs('teacher.tasks.index') ? $active : $normal }}">
                {{ __('messages.menu.my_tasks') }}
            </a>
            <a href="{{ route('teacher.tasks.create') }}"
               class="{{ request()->routeIs('teacher.tasks.create') ? $active : $normal }}">
                {{ __('messages.menu.add_task') }}
            </a>
            <a href="{{ route('teacher.applications.index') }}"
               class="{{ request()->routeIs('teacher.applications.*') ? $active : $normal }}">
                {{ __('messages.menu.applications') }}
            </a>
        @endif

        @if ($user->isStudent())
            <a href="{{ route('student.tasks.index') }}"
               class="{{ request()->routeIs('student.tasks.*') ? $active : $normal }}">
                {{ __('messages.menu.available_tasks') }}
            </a>
            <a href="{{ route('student.applications.index') }}"
               class="{{ request()->routeIs('student.applications.*') ? $active : $normal }}">
                {{ __('messages.menu.my_applications') }}
            </a>
        @endif
    </nav>

    {{-- Desno: prekidač jezika. app()->getLocale() = trenutno aktivan jezik. --}}
    <div class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
        <span>{{ __('messages.menu.language') }}:</span>
        <a href="{{ route('locale.switch', 'hr') }}"
           class="{{ app()->getLocale() === 'hr' ? 'font-bold underline' : '' }}">HR</a>
        <span>|</span>
        <a href="{{ route('locale.switch', 'en') }}"
           class="{{ app()->getLocale() === 'en' ? 'font-bold underline' : '' }}">EN</a>
    </div>
</div>

{{-- Poruka o uspjehu --}}
@if (session('status'))
    <div class="mb-4 rounded-md bg-green-100 px-4 py-3 text-green-800">
        {{ session('status') }}
    </div>
@endif

{{-- Poruka o grešci (poslovno pravilo prekršeno) --}}
@if (session('error'))
    <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">
        {{ session('error') }}
    </div>
@endif

{{-- Greške validacije (npr. prazno polje) – $errors postoji u svakom pogledu --}}
@if ($errors->any())
    <div class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
