<?php

/*
|--------------------------------------------------------------------------
| lang/en/messages.php – ENGLESKI prijevodi
|--------------------------------------------------------------------------
| Isti ključevi kao u lang/hr/messages.php, samo s engleskim tekstom.
| Laravel bira ovu datoteku kad je aktivan jezik 'en' (vidi SetLocale middleware).
*/

return [
    'menu' => [
        'users' => 'Users',
        'my_tasks' => 'My theses',
        'add_task' => 'Add thesis',
        'applications' => 'Student applications',
        'available_tasks' => 'Available theses',
        'my_applications' => 'My applications',
        'language' => 'Language',
    ],

    'roles' => [
        'admin' => 'Administrator',
        'nastavnik' => 'Teacher',
        'student' => 'Student',
    ],

    'study_types' => [
        'strucni' => 'Professional',
        'preddiplomski' => 'Undergraduate',
        'diplomski' => 'Graduate',
    ],

    'status' => [
        'pending' => 'Pending',
        'accepted' => 'Accepted',
    ],

    'users' => [
        'title' => 'User management',
        'name' => 'Name',
        'email' => 'Email',
        'role' => 'Role',
        'change_role' => 'Change role',
        'save' => 'Save',
        'own_role_note' => 'You cannot change your own role',
    ],

    'tasks' => [
        'my_tasks_title' => 'My final and graduate theses',
        'add_title' => 'Add a new thesis',
        'naziv' => 'Thesis title (Croatian)',
        'naziv_en' => 'Thesis title (English)',
        'zadatak' => 'Thesis assignment',
        'study_type' => 'Study type',
        'choose_type' => '-- choose study type --',
        'applications_count' => 'Applications',
        'delete' => 'Delete',
        'confirm_delete' => 'Are you sure you want to delete this thesis?',
        'empty' => 'There are no theses yet.',
        'submit' => 'Save thesis',
    ],

    'teacher_apps' => [
        'title' => 'Student applications for my theses',
        'student' => 'Student',
        'priority' => 'Priority',
        'status' => 'Status',
        'accept' => 'Accept',
        'accepted_student' => 'Accepted student',
        'no_applications' => 'Nobody has applied for this thesis yet.',
        'only_priority_1' => 'Only an application with priority 1 can be accepted',
    ],

    'student' => [
        'available_title' => 'Theses you can apply for',
        'empty' => 'There are currently no theses you can apply for.',
        'teacher' => 'Teacher',
        'priority' => 'Priority',
        'apply' => 'Apply',
        'no_free_priority' => 'You have used all 5 priorities. Withdraw an application to be able to apply for a new thesis.',
        'already_accepted' => 'You have already been accepted for a thesis, so you can no longer apply.',
        'my_apps_title' => 'My applications',
        'my_apps_empty' => 'You have not applied for any thesis yet.',
        'task' => 'Thesis',
        'withdraw' => 'Withdraw application',
    ],

    // Success messages (session 'status')
    'flash' => [
        'role_updated' => 'The role of :name has been changed to: :role.',
        'cannot_change_self' => 'You cannot change your own role.',
        'task_created' => 'The thesis has been added successfully.',
        'task_deleted' => 'The thesis has been deleted.',
        'applied' => 'Your application has been sent.',
        'withdrawn' => 'The application has been withdrawn.',
        'accepted' => 'Student :student has been accepted for the thesis.',
    ],

    // Error messages (session 'error')
    'errors' => [
        'not_priority_1' => 'A student can only be accepted for a thesis they gave priority 1.',
        'task_taken' => 'A student has already been accepted for this thesis.',
        'student_has_accepted' => 'This student has already been accepted for another thesis.',
        'already_accepted' => 'You have already been accepted for a thesis, so you cannot apply.',
        'task_unavailable' => 'Another student has been accepted for this thesis in the meantime.',
        'already_applied' => 'You have already applied for this thesis.',
        'max_applications' => 'You can have at most 5 applications.',
        'priority_taken' => 'You have already assigned that priority to another thesis.',
        'cannot_withdraw' => 'An accepted application cannot be withdrawn.',
    ],
];
