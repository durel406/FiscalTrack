| Dossier de suivi historique | `/dossier-suivi/enregistrer` | Aucun ecran Blade identifie dans le parcours actuel | `app/Http/Controllers/DossierSuiviController.php`, `app/DossierSuivi.php`, migration `2026_09_14_184630_create_dossier_suivi_table.php`; endpoint actif, mais absent des ecrans visibles |
# Guide des fonctionnalites FiscalTrack

Ce guide est l'index du code de l'application. Les fichiers sous `vendor/`, `public/vendor/`, `node_modules/` et les bundles compiles sont des dependances ou des artefacts : ils ne contiennent pas le code metier a modifier.

## Parcours des ecrans

| Fonctionnalite visible | Route principale | Vue | Traitement et donnees |
| --- | --- | --- | --- |
| Accueil et connexion | `/`, `/login`, `/logout` | `resources/views/welcome.blade.php`, `resources/views/auth/login.blade.php` | `app/Http/Controllers/Auth/LoginController.php`, `app/User.php` |
| Tableau de bord et indicateurs | `/dashboard` | `resources/views/dashboard.blade.php`, `resources/views/layouts/app.blade.php` | `routes/web.php` appelle `DeclarationController::donneesSuivi()`; `app/Services/FiscalSuiviService.php` calcule les indicateurs; modeles `Obligation`, `Document`, `Contribuable`, `AppNotification` |
| Contribuables | `/contribuables` et actions `/contribuables` | `resources/views/contribuables/index.blade.php` | `app/Http/Controllers/ContribuableController.php`, `app/Contribuable.php`; suivi et lien de verification via `DeclarationController` |
| Documents GED | `/documents` et `/documents/{id}` | `resources/views/documents/index.blade.php` | `app/Http/Controllers/DocumentController.php`, `app/Document.php`, `app/Contribuable.php`, `app/Obligation.php`; fichiers sur le disque public Laravel |
| Archives GED | `/archives` et actions d'archivage/restauration | `resources/views/archives/index.blade.php` | `DocumentController::archivesPage`, `archive`, `restore`; modele `app/Document.php` |
| Obligations et declarations | `/declarations`, `/declarations/types`, `/obligations` | `resources/views/declarations/index.blade.php`, `resources/views/declarations/types.blade.php` | `app/Http/Controllers/DeclarationController.php`, `app/Services/FiscalSuiviService.php`, `app/Obligation.php`, `app/TrackedDocType.php`, `app/DeclarationStatut.php` |
| Justificatifs d'obligations | `/obligations/{id}/justificatif` | `resources/views/declarations/index.blade.php` | `DeclarationController`, `app/Document.php`, `app/Obligation.php`; ajout de document rattache a une obligation |
| Notifications d'echeance | `/notifications`, `/api/notifications` | `resources/views/notifications/index.blade.php`, `resources/views/layouts/app.blade.php` | `app/Http/Controllers/NotificationController.php`, `app/Services/FiscalSuiviService.php`, `app/AppNotification.php`, `app/Console/Commands/SyncEcheanceNotifications.php` |
| Comptes utilisateurs | `/comptes`, `/users` | `resources/views/comptes/index.blade.php` | `app/Http/Controllers/UserController.php`, `app/User.php`; les routes HTML initialisent les donnees dans `routes/web.php` |
| Profil, photo et mot de passe | `/profile`, `/profile/photo`, `/profile/password` | `resources/views/profile/index.blade.php`, `resources/views/layouts/app.blade.php` | `app/Http/Controllers/ProfileController.php`, `app/User.php`, migration `2026_11_01_090000_add_photo_path_to_users_table.php` |
| Parametres | `/settings` | `resources/views/settings/index.blade.php` | `ProfileController::settings` |
| Dossier de suivi historique | `/dossier-suivi/enregistrer` | Aucun ecran Blade identifie dans le parcours actuel | `app/Http/Controllers/DossierSuiviController.php`, `app/DossierSuivi.php`, migration `2026_09_14_184630_create_dossier_suivi_table.php`; attention au namespace invalide `App\Models\DossierSuivi` dans le controleur |

## Fichiers transversaux

- `routes/web.php` : routes du site, middleware d'authentification, donnees initiales partagees avec les pages.
- `app/Providers/AppServiceProvider.php` : injecte le profil connecte, les notifications, les indicateurs et les obligations dans le layout commun.
- `app/Http/Controllers/Controller.php` : classe parente des controleurs HTTP.
- `app/Services/FiscalSuiviService.php` : regles de calcul des indicateurs, formatage pour l'interface et synchronisation des notifications. Le miroir `DeclarationStatut` sert encore a la compatibilite et ne doit pas etre supprime sans migration des usages.
- `resources/views/layouts/app.blade.php` : structure partagee (barre d'application, navigation laterale, profil, notifications, styles et comportements communs).
- Les anciens fragments `resources/views/partials/appbar.blade.php`, `sidebar.blade.php`, `icons.blade.php` et `modals.blade.php` n'etaient references par aucune vue active. Les copies non utilisees ont ete retirees; l'interface actuelle est definie dans `resources/views/layouts/app.blade.php` et dans les vues de chaque module.
- `public/js/fiscaltrack.js`, `public/css/fiscaltrack.css` : assets applicatifs; `public/js/app.js` et `public/css/app.css` sont des bundles de dependances.
- `database/migrations/` : schema des utilisateurs, contribuables, dossiers, documents, types fiscaux, obligations, notifications et photo de profil.
- `tests/Feature/NotificationSyncTest.php` : test de synchronisation des notifications.

## Nettoyage effectue

- Suppression de `app/Http/Controllers/ArchiveController.php` : aucun appel depuis les routes, les vues ou les tests; les pages d'archives sont servies par `DocumentController`.
- Suppression de `app/Http/Controllers/DashboardController.php` : aucun appel depuis les routes, les vues ou les tests; `/dashboard` utilise directement `DeclarationController::donneesSuivi()`.
- Suppression des quatre anciens fragments Blade non inclus sous `resources/views/partials/`; les vues actives integrent deja ces elements.
- Suppression de deux anciennes definitions de routes commentees dans `routes/web.php` et correction d'un commentaire devenu faux sur le modele Contribuable.
- Aucun fichier de dependance, bundle, stockage utilisateur ou code actif du parcours actuel n'a ete supprime.