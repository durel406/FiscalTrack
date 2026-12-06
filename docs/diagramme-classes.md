# Diagramme de classes FiscalTrack

Ce diagramme décrit la structure actuelle de FiscalTrack, notamment les modèles Eloquent placés directement dans le namespace `App` (fichiers `app/*.php`). Pour `Contribuable`, les attributs affichés sont volontairement limités aux champs visibles sur la page et la fiche de la visualisation; les autres colonnes de persistance non affichées à l’écran sont omises de cette vue. Les types sont indicatifs; les identifiants et dates techniques Laravel ne sont pas montrés dans cette classe de présentation.

```mermaid
classDiagram
direction LR

class Contribuable {
  +string nom_raison_sociale
  +string prenom_sigle
  +string niu
  +string activite_principale
  +string regime
  +string centre_rattachement
  +string ville
  +string quartier
  +string lieux_dit
  +obligations()
}

class Obligation {
  +int id
  +int contribuable_id
  +int tracked_doc_type_id
  +int annee
  +string periode
  +date date_limite
  +date date_depot
  +string statut
  +string organisme
  +int montant
  +string resultat_controle
  +text commentaire_controle
  +date date_controle
  +contribuable()
  +trackedDocType()
  +documents()
  +notifications()
  +hasJustificatif()
  +isCloturee()
  +effectiveStatut()
  +joursAvantEcheance()
  +suggestDeadline(annee, periode, periodicite)$
  +toFront()
  +periodeLabel(periode)$
  +echeanceBucket(jours, cloturee)$
}

class TrackedDocType {
  +int id
  +string nom
  +string periodicite
  +string organisme_defaut
  +statuts()
  +obligations()
  +toFront()
}

class Document {
  +int id
  +string nom
  +string type
  +string fournisseur
  +int montant
  +int contribuable_id
  +int obligation_id
  +string fichier_path
  +string fichier_nom
  +string fichier_mime
  +datetime archived_at
  +contribuable()
  +obligation()
  +scopeActifs(query)$
  +scopeArchives(query)$
  +toFront()
}

class AppNotification {
  +int id
  +int obligation_id
  +int user_id
  +string type
  +string title
  +text message
  +string dedupe_key
  +datetime read_at
  +obligation()
  +scopeUnread(query)$
  +toFront()
}

class DeclarationStatut {
  +int id
  +int contribuable_id
  +int tracked_doc_type_id
  +string statut
  +contribuable()
  +trackedDocType()
}

class DossierSuivi {
  +int id
  +string nom_entreprise
  +int annee
}

class User {
  +int id
  +string name
  +string email
  +datetime email_verified_at
  +string password
  +string remember_token
  +string role
  +string status
  +string identifiant
}

class ContribuableController {
  +index()
  +store(request)
  +update(request, contribuable)
  +destroy(contribuable)
  -validated(request)
}

class ContribuablesPage {
  <<boundary>>
  +afficherListe()
  +rechercherContribuable(terme)
  +filtrerParNIU(niu)
  +filtrerParRegime(regime)
  +consulterFiche(contribuable)
  +ajouterContribuable()
  +modifierContribuable(contribuable)
  +supprimerContribuable(contribuable)
  +exporterExcel()
}

class FiscalSuiviService {
  +kpis()
  +syncNotifications()
  +listObligationsForFront()
  +listNotificationsForFront()
  +mirrorDeclarationStatut(obligation)
}

Contribuable "1" --> "0..*" Obligation : obligations
TrackedDocType "1" --> "0..*" Obligation : obligations
Contribuable "0..1" <-- "0..*" Document : contribuable_id nullable
Obligation "0..1" <-- "0..*" Document : obligation_id nullable
Obligation "0..1" <-- "0..*" AppNotification : obligation_id nullable
Contribuable "1" --> "0..*" DeclarationStatut : contribuable_id
TrackedDocType "1" --> "0..*" DeclarationStatut : tracked_doc_type_id

ContribuablesPage ..> ContribuableController : appels CRUD / page
ContribuableController ..> Contribuable : lit et modifie
FiscalSuiviService ..> Obligation : calcule le suivi
FiscalSuiviService ..> Document : compte les pièces GED
FiscalSuiviService ..> AppNotification : synchronise les alertes
FiscalSuiviService ..> Contribuable : calcule les KPI
FiscalSuiviService ..> DeclarationStatut : maintient le miroir historique
```

## Lecture des relations

- La page Contribuables visible dans l’application présente la raison sociale, le prénom/sigle, le NIU, l’activité principale, le régime, le centre de rattachement et l’adresse (ville, quartier, lieux-dit). Elle permet également recherche, filtres, consultation, ajout, modification, suppression et export Excel.
- `ContribuableController` charge la liste initiale et fournit les opérations serveur de création, mise à jour et suppression; la consultation détaillée et les filtres sont des interactions de la page, pas des méthodes serveur séparées dans ce contrôleur.
- Un contribuable possède zéro à plusieurs obligations; chaque obligation concerne exactement un contribuable.
- Un type de document suivi est associé à zéro ou plusieurs obligations et statuts hérités.
- Un document peut être rattaché à zéro ou un contribuable et à zéro ou une obligation. Les deux clés étrangères sont nullable.
- Une obligation peut produire plusieurs documents et notifications. La clé `obligation_id` des notifications est nullable.
- `DeclarationStatut` conserve un statut par couple contribuable/type de document. Dans la structure actuelle, `Obligation` porte le suivi détaillé par année et période; `FiscalSuiviService::mirrorDeclarationStatut()` met à jour l’ancienne matrice pour compatibilité.
- `DossierSuivi` et `User` n’ont pas de relations Eloquent déclarées vers les autres classes représentées. `AppNotification.user_id` est une colonne nullable, mais le modèle et la migration ne déclarent pas de relation/clée étrangère vers `User`.

## Points de structure à noter

- Le modèle réel `DossierSuivi` se trouve dans `app/DossierSuivi.php` et déclare le namespace `App`. En revanche, `DossierSuiviController` importe `App\Models\DossierSuivi`, alors que `app/Models` est vide. Le contrôleur vise donc une classe différente de celle représentée ici et son import doit être corrigé pour être cohérent.
- Le diagramme inclut désormais le contrôleur et la page Contribuables observés; les autres contrôleurs HTTP restent hors du périmètre de cette vue.
- Les champs de mot de passe de `User` sont cachés lors de la sérialisation Laravel. Le champ `Contribuable.pass` a des accesseurs de chiffrement dans son modèle.