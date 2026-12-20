<?php

/*
|--------------------------------------------------------------------------
| lang/hr/messages.php – HRVATSKI prijevodi
|--------------------------------------------------------------------------
| Datoteka vraća polje: 'ključ' => 'tekst'. U pogledima se dohvaća s
| __('messages.ključ') – "messages" je ime datoteke, a točka ulazi u ugniježđena
| polja (npr. __('messages.menu.users') = $messages['menu']['users']).
| Isti ključevi moraju postojati i u lang/en/messages.php.
| ":name" u tekstu je rezervirano mjesto – zamijeni se vrijednošću iz
| __('...', ['name' => 'Ana']).
*/

return [
    'menu' => [
        'users' => 'Korisnici',
        'my_tasks' => 'Moji radovi',
        'add_task' => 'Dodaj rad',
        'applications' => 'Prijave studenata',
        'available_tasks' => 'Dostupni radovi',
        'my_applications' => 'Moje prijave',
        'language' => 'Jezik',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'nastavnik' => 'Nastavnik',
        'student' => 'Student',
    ],

    'study_types' => [
        'strucni' => 'Stručni',
        'preddiplomski' => 'Preddiplomski',
        'diplomski' => 'Diplomski',
    ],

    'status' => [
        'pending' => 'Na čekanju',
        'accepted' => 'Prihvaćen',
    ],

    'users' => [
        'title' => 'Upravljanje korisnicima',
        'name' => 'Ime',
        'email' => 'E-pošta',
        'role' => 'Uloga',
        'change_role' => 'Promjena uloge',
        'save' => 'Spremi',
        'own_role_note' => 'Vlastitu ulogu ne možete mijenjati',
    ],

    'tasks' => [
        'my_tasks_title' => 'Moji završni i diplomski radovi',
        'add_title' => 'Dodavanje novog rada',
        'naziv' => 'Naziv rada',
        'naziv_en' => 'Naziv rada na engleskom',
        'zadatak' => 'Zadatak rada',
        'study_type' => 'Tip studija',
        'choose_type' => '-- odaberite tip studija --',
        'applications_count' => 'Broj prijava',
        'delete' => 'Obriši',
        'confirm_delete' => 'Jeste li sigurni da želite obrisati ovaj rad?',
        'empty' => 'Još nema radova.',
        'submit' => 'Spremi rad',
    ],

    'teacher_apps' => [
        'title' => 'Prijave studenata na moje radove',
        'student' => 'Student',
        'priority' => 'Prioritet',
        'status' => 'Status',
        'accept' => 'Prihvati',
        'accepted_student' => 'Prihvaćen student',
        'no_applications' => 'Nitko se još nije prijavio na ovaj rad.',
        'only_priority_1' => 'Može se prihvatiti samo prijava s prioritetom 1',
    ],

    'student' => [
        'available_title' => 'Radovi na koje se možete prijaviti',
        'empty' => 'Trenutno nema radova na koje se možete prijaviti.',
        'teacher' => 'Nastavnik',
        'priority' => 'Prioritet',
        'apply' => 'Prijavi se',
        'no_free_priority' => 'Iskoristili ste svih 5 prioriteta. Povucite neku prijavu da biste se mogli prijaviti na novi rad.',
        'already_accepted' => 'Već ste prihvaćeni na jedan rad, pa se više ne možete prijavljivati.',
        'my_apps_title' => 'Moje prijave',
        'my_apps_empty' => 'Još se niste prijavili ni na jedan rad.',
        'task' => 'Rad',
        'withdraw' => 'Povuci prijavu',
    ],

    // Poruke uspjeha (session 'status')
    'flash' => [
        'role_updated' => 'Korisniku :name uloga je promijenjena u: :role.',
        'cannot_change_self' => 'Ne možete promijeniti vlastitu ulogu.',
        'task_created' => 'Rad je uspješno dodan.',
        'task_deleted' => 'Rad je obrisan.',
        'applied' => 'Prijava je uspješno poslana.',
        'withdrawn' => 'Prijava je povučena.',
        'accepted' => 'Student :student je prihvaćen na rad.',
    ],

    // Poruke grešaka (session 'error')
    'errors' => [
        'not_priority_1' => 'Student se može prihvatiti samo na rad kojem je dao prioritet 1.',
        'task_taken' => 'Na ovaj rad je već prihvaćen student.',
        'student_has_accepted' => 'Ovaj student je već prihvaćen na drugi rad.',
        'already_accepted' => 'Već ste prihvaćeni na rad pa se ne možete prijavljivati.',
        'task_unavailable' => 'Na ovaj rad je u međuvremenu prihvaćen drugi student.',
        'already_applied' => 'Već ste se prijavili na ovaj rad.',
        'max_applications' => 'Možete imati najviše 5 prijava.',
        'priority_taken' => 'Taj prioritet ste već dodijelili drugom radu.',
        'cannot_withdraw' => 'Prihvaćenu prijavu nije moguće povući.',
    ],
];
