<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web — FiscalTrack
|--------------------------------------------------------------------------
| Définit les écrans publics d'authentification, les portails par rôle,
| les actions CRUD sur les contribuables, documents, obligations et comptes.
*/

// ---- Page d'accueil publique ou redirection vers l'espace connecté ----
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('accueil')
        : view('splash');
})->name('welcome');

// ---- Authentification & réinitialisation de mot de passe ----
Route::get('/login', 'Auth\LoginController@showLoginForm')->name('login')->middleware('guest');
Route::post('/login', 'Auth\LoginController@login')->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', 'Auth\LoginController@logout')->name('logout')->middleware('auth');
Route::get('/accueil', 'AccueilController@index')->name('accueil')->middleware(['auth', 'role:admin,comptable,responsable_fiscal,contribuable']);
Route::get('/password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request')->middleware('guest');
Route::post('/password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email')->middleware('guest');
Route::get('/password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset')->middleware('guest');
Route::post('/password/reset', 'Auth\ResetPasswordController@reset')->name('password.update')->middleware('guest');

// ---- Gestion des contribuables, fiche détaillée, export PDF et fichiers GED ----
Route::post('/contribuables', 'ContribuableController@store')->name('contribuables.store')->middleware(['auth', 'role:admin,comptable']);
Route::post('/contribuables/bulk', 'ContribuableController@bulkDestroy')->name('contribuables.bulk')->middleware(['auth', 'role:admin']);
Route::put('/contribuables/{contribuable}', 'ContribuableController@update')->name('contribuables.update')->middleware(['auth', 'role:admin,comptable']);
Route::delete('/contribuables/{contribuable}', 'ContribuableController@destroy')->name('contribuables.destroy')->middleware(['auth', 'role:admin']);
Route::get('/contribuables/{contribuable}/detail', 'ContribuableController@show')->name('contribuables.show')->middleware(['auth', 'role:admin,comptable,responsable_fiscal']);
Route::get('/contribuables/{contribuable}/fiche/download', 'ContribuableController@downloadFiche')->name('contribuables.fiche.download')->middleware(['auth', 'role:admin,comptable,responsable_fiscal']);
Route::get('/documents/{id}/fichier', 'DocumentController@fichier')->name('documents.fichier')->middleware('auth');

// ---- Portail dédié au rôle Contribuable ----
Route::get('/espace-contribuable', 'ContribuablePortalController@index')
    ->name('contribuable.portal')
    ->middleware(['auth', 'role:contribuable']);
Route::put('/espace-contribuable/mot-de-passe', 'ProfileController@updatePassword')
    ->name('contribuable.password.update')
    ->middleware(['auth', 'role:contribuable', 'throttle:5,1']);

// ---- API JSON des notifications in-app (tous rôles actifs) ----
Route::middleware(['auth', 'role:admin,comptable,responsable_fiscal,contribuable'])->group(function () {
    Route::get('/api/notifications', 'NotificationController@listJson')->name('notifications.list');
    Route::patch('/api/notifications/{id}/read', 'NotificationController@markRead')->name('notifications.read');
    Route::post('/api/notifications/read-all', 'NotificationController@markAllRead')->name('notifications.readAll');
});
/*
|--------------------------------------------------------------------------
| $authUser : partagé par toutes les pages protégées (utilisé dans le layout)
|--------------------------------------------------------------------------
| C'est exactement le tableau que vous construisiez déjà dans l'ancienne
| route /dashboard, extrait ici pour ne pas le dupliquer sur les 7 écrans.
*/
if (! function_exists('fiscaltrackAuthUser')) {
    function fiscaltrackAuthUser(): array
    {
        $roleLabels = [
            'admin' => 'Administrateur',
            'comptable' => 'Comptable',
            'fiscal' => 'Responsable fiscal',
            'responsable_fiscal' => 'Responsable fiscal',
            'contribuable' => 'Contribuable',
        ];
        $user = auth()->user();
        $roleKey = $user->role === 'responsable_fiscal' ? 'fiscal' : $user->role;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $roleKey,
            'role_label' => $roleLabels[$user->role] ?? $user->role,
            'photo_url' => $user->photo_path ? \Illuminate\Support\Facades\Storage::disk('public')->url($user->photo_path) : null,
        ];
    }
}

/*
|--------------------------------------------------------------------------
| $initialUsers : uniquement nécessaire sur l'écran Comptes utilisateurs
|--------------------------------------------------------------------------
*/
if (! function_exists('fiscaltrackInitialUsers')) {
    function fiscaltrackInitialUsers()
    {
        $roleMap = [
            'admin' => 'Administrateur',
            'comptable' => 'Comptable',
            'responsable_fiscal' => 'Responsable fiscal',
            'fiscal' => 'Responsable fiscal',
        ];

        return \App\User::orderBy('name')->get()->map(function ($user) use ($roleMap) {
            $roleKey = $user->role === 'responsable_fiscal' ? 'fiscal' : $user->role;

            return [
                'id' => $user->id,
                'nom' => $user->name,
                'email' => $user->email,
                'role' => $roleMap[$user->role] ?? $user->role,
                'role_key' => $roleKey,
                'statut' => $user->status ?: 'active',
                'contribuable_id' => $user->contribuable_id,
            ];
        })->values();
    }
}

Route::middleware(['auth', 'role:admin,comptable,responsable_fiscal'])->group(function () {

    // ---- Tableau de bord ----
    Route::get('/dashboard', function () {
        $data = \App\Http\Controllers\DeclarationController::donneesSuivi();
        $data['authUser'] = fiscaltrackAuthUser();

        return view('dashboard', $data);
    })->name('dashboard');

    // ---- Contribuables ----
    Route::get('/contribuables', function () {
        return view('contribuables.index', [
            'authUser' => fiscaltrackAuthUser(),
            'initialContribuables' => \App\Contribuable::withCount(['obligations', 'documents'])
                ->addSelect([
                    'last_download_at' => \App\DocumentDownload::select('created_at')
                        ->whereColumn('contribuable_id', 'contribuables.id')
                        ->latest()
                        ->limit(1),
                ])
                ->latest()
                ->get(),
        ]);
    })->name('contribuables.index')->middleware('role:admin,comptable');

    // ---- Documents (GED) et actions de gestion ----
    Route::middleware('role:admin,comptable')->group(function () {
        Route::get('/documents', 'DocumentController@page')->name('documents.index');
        Route::post('/documents', 'DocumentController@store')->name('documents.store');
        Route::post('/documents/bulk', 'DocumentController@bulk')->name('documents.bulk');
        Route::put('/documents/{id}', 'DocumentController@update')->name('documents.update');
        Route::patch('/documents/{id}/archive', 'DocumentController@archive')->name('documents.archive');
        Route::patch('/documents/{id}/restore', 'DocumentController@restore')->name('documents.restore');
        Route::delete('/documents/{id}', 'DocumentController@destroy')->name('documents.destroy');
    });

    // ---- Archives / Corbeille unifiée ----
    Route::get('/archives', 'ArchiveController@index')->name('archives.index');
    Route::get('/archives/items', 'ArchiveController@items')->name('archives.items');
    Route::patch('/archives/{type}/{id}/restore', 'ArchiveController@restore')->name('archives.restore');
    Route::post('/archives/bulk', 'ArchiveController@bulk')->name('archives.bulk');
    Route::delete('/archives/{type}/{id}', 'ArchiveController@forceDestroy')->name('archives.destroy')->middleware('role:admin');
    Route::post('/archives/empty', 'ArchiveController@emptyTrash')->name('archives.empty')->middleware('role:admin');

    // ---- Déclaration ----
    Route::get('/declarations', 'DeclarationController@page')->name('declarations.index');
    Route::get('/declarations/types', 'DeclarationController@typesPage')->name('declarations.types');
    Route::post('/obligations/{id}/renew', 'DeclarationController@renewObligation');

    // ---- Notifications ----
    Route::get('/notifications', 'NotificationController@index')->name('notifications.index');

    // ---- Profil & paramètres ----
    Route::get('/profile', 'ProfileController@show')->name('profile.index');
    Route::put('/profile', 'ProfileController@update')->name('profile.update');
    Route::post('/profile/photo', 'ProfileController@updatePhoto')->name('profile.photo');
    Route::put('/profile/password', 'ProfileController@updatePassword')->name('profile.password');
    Route::get('/settings', 'ProfileController@settings')->name('settings.index');

    // ---- Comptes utilisateurs (page HTML) ----
    Route::middleware('role:admin')->group(function () {
        Route::get('/comptes', function () {
            return view('comptes.index', [
                'authUser' => fiscaltrackAuthUser(),
                'initialUsers' => fiscaltrackInitialUsers(),
                'initialContribuables' => \App\Contribuable::orderBy('nom_raison_sociale')
                    ->get(['id', 'nom', 'nom_raison_sociale', 'email', 'niu']),
            ]);
        })->name('comptes.index');
        Route::get('/compte', function () {
            return redirect()->route('comptes.index');
        });
    });

    // ---- API JSON Comptes utilisateurs ----
    Route::get('/users', 'UserController@index')->name('users.index');
    Route::post('/users', 'UserController@store')->name('users.store');
    Route::post('/users/bulk', 'UserController@bulkDestroy')->name('users.bulk');
    Route::put('/users/{id}', 'UserController@update')->name('users.update');
    Route::patch('/users/{id}/toggle-status', 'UserController@toggleStatus')->name('users.toggle');
    Route::delete('/users/{id}', 'UserController@destroy')->name('users.destroy');

    // ---- Types à suivre + matrice legacy ----
    Route::post('/tracked-doc-types', 'DeclarationController@storeTrackedDocType');
    Route::post('/tracked-doc-types/bulk', 'DeclarationController@bulkDestroyTrackedDocTypes');
    Route::put('/tracked-doc-types/{id}', 'DeclarationController@updateTrackedDocType');
    Route::delete('/tracked-doc-types/{id}', 'DeclarationController@destroyTrackedDocType');
    Route::patch('/tracked-doc-types/{id}/deadline', 'DeclarationController@updateDeadline');
    Route::post('/declaration-statuts', 'DeclarationController@storeStatut');
    Route::patch('/contribuables/{id}/organisme', 'DeclarationController@updateOrganisme');
    Route::patch('/contribuables/{id}/lien-verification', 'DeclarationController@updateLienVerification');

    // ---- Obligations fiscales (suivi) ----
    Route::get('/obligations', 'DeclarationController@indexObligations');
    Route::post('/obligations', 'DeclarationController@storeObligation');
    Route::post('/obligations/bulk', 'DeclarationController@bulkDestroyObligations');
    Route::patch('/obligations/{id}', 'DeclarationController@updateObligation');
    Route::delete('/obligations/{id}', 'DeclarationController@destroyObligation');
    Route::post('/obligations/{id}/justificatif', 'DeclarationController@attachJustificatif');
});
