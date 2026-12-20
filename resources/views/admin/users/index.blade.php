{{--
    admin/users/index.blade.php – ADMIN: popis korisnika i promjena uloge.
    Podatke šalje UserController@index: $users (stranicirani popis) i $roles (popis uloga).

    <x-app-layout> = Breezeov glavni layout (gornja traka, odjava...).
    Sve unutar njega ide u $slot, a <x-slot name="header"> u zaglavlje.
--}}
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('messages.users.title') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @include('partials.menu')

            <div class="bg-white dark:bg-gray-800 shadow-sm sm:rounded-lg p-6 text-gray-900 dark:text-gray-100 overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-gray-300 dark:border-gray-600">
                            <th class="py-2 pr-4">{{ __('messages.users.name') }}</th>
                            <th class="py-2 pr-4">{{ __('messages.users.email') }}</th>
                            <th class="py-2 pr-4">{{ __('messages.users.role') }}</th>
                            <th class="py-2">{{ __('messages.users.change_role') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- @foreach = petlja kroz sve korisnike; $u je trenutni redak --}}
                        @foreach ($users as $u)
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="py-2 pr-4">{{ $u->name }}</td>
                                <td class="py-2 pr-4">{{ $u->email }}</td>
                                <td class="py-2 pr-4">{{ __('messages.roles.' . $u->role) }}</td>
                                <td class="py-2">
                                    @if ($u->is(auth()->user()))
                                        {{-- Vlastitu ulogu admin ne može mijenjati (vidi UserController) --}}
                                        <span class="text-gray-500">{{ __('messages.users.own_role_note') }}</span>
                                    @else
                                        {{--
                                            Forma šalje PATCH na /admin/users/{id}/role.
                                            Preglednici znaju slati samo GET i POST, pa @method('PATCH')
                                            doda skriveno polje _method koje Laravel prepozna.
                                            @csrf = obavezni zaštitni token protiv CSRF napada.
                                        --}}
                                        <form method="POST" action="{{ route('admin.users.role', $u) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <select name="role" class="rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-900 text-sm">
                                                @foreach ($roles as $role)
                                                    {{-- @selected = doda atribut selected na trenutnu ulogu --}}
                                                    <option value="{{ $role }}" @selected($u->role === $role)>
                                                        {{ __('messages.roles.' . $role) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-indigo-500">
                                                {{ __('messages.users.save') }}
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Poveznice za stranice (paginate(15) u kontroleru) --}}
                <div class="mt-4">{{ $users->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
