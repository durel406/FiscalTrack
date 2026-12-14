# Guide d'utilisation de FiscalTrack

Ce guide présente les écrans et les opérations courantes de FiscalTrack. Il s'adresse aux administrateurs, comptables, responsables fiscaux et contribuables.

> **À propos des captures :** les illustrations ont été réalisées dans un environnement de démonstration isolé. Les noms, adresses, montants et échéances visibles sont fictifs. N'utilisez pas ces exemples comme identifiants de connexion.

## Sommaire

1. [Accès et navigation](#acces-navigation)
2. [Accueil et tableau de bord](#accueil-tableau-de-bord)
3. [Gestion des contribuables](#gestion-contribuables)
4. [Obligations et types d'obligations](#obligations-types)
5. [Documents et archives](#documents-archives)
6. [Notifications](#notifications)
7. [Comptes utilisateurs](#comptes-utilisateurs)
8. [Profil et paramètres](#profil-parametres)
9. [Espace contribuable](#espace-contribuable)
10. [Déconnexion et bonnes pratiques](#deconnexion-bonnes-pratiques)

## 1. Accès et navigation <a id="acces-navigation"></a>

### Se connecter

1. Ouvrez l'adresse de FiscalTrack communiquée par votre organisation.
2. Saisissez l'adresse e-mail complète associée à votre compte, par exemple `nom@entreprise.com`, puis votre mot de passe.
3. Utilisez l'icône en forme d'œil pour vérifier le mot de passe si nécessaire, puis sélectionnez **Se connecter**.
4. En cas d'erreur, vérifiez l'orthographe de l'adresse complète et du mot de passe. Après plusieurs tentatives refusées, attendez avant de réessayer ou contactez l'administrateur.

![Écran de connexion](./captures-utilisation/01-connexion.png)

### Mot de passe oublié

1. Depuis la connexion, sélectionnez **Mot de passe oublié ?**
2. Saisissez l'adresse e-mail de votre compte et demandez le lien de réinitialisation.
3. Ouvrez le message reçu et suivez le lien. Vérifiez aussi les courriers indésirables.
4. Revenez à la connexion avec le lien prévu à cet effet. Si aucun message n'arrive, demandez de l'aide à l'administrateur.

![Réinitialisation du mot de passe](./captures-utilisation/13-mot-de-passe-oublie.png)

### Se repérer dans l'application

- La barre supérieure donne accès à la recherche globale, aux notifications, à la langue, au mode d'affichage et au profil.
- Le menu vertical de gauche ouvre les modules autorisés pour votre rôle. Son bouton permet de le réduire ou de le rouvrir.
- La recherche globale porte sur les pages et les données accessibles au compte connecté. Dans les tableaux, utilisez aussi la recherche et les filtres propres au module.
- Utilisez **Réinitialiser** pour effacer les filtres d'une liste et revenir à son affichage initial.

### Accès selon le rôle

| Rôle | Principaux espaces accessibles |
| --- | --- |
| Administrateur | Tous les modules, y compris les comptes utilisateurs et les suppressions définitives réservées à l'administration. |
| Comptable | Tableau de bord, contribuables, obligations, documents, archives, notifications, profil et paramètres. |
| Responsable fiscal | Tableau de bord, obligations et types, notifications, profil et paramètres. |
| Contribuable | Accueil et espace personnel associé à sa fiche : obligations, justificatifs disponibles, alertes et changement de mot de passe. |

Le menu et la recherche s'adaptent au rôle connecté. Si un module n'apparaît pas, demandez à l'administrateur de vérifier vos droits.

## 2. Accueil et tableau de bord <a id="accueil-tableau-de-bord"></a>

### Accueil des applications

La page **Applications** présente les modules auxquels votre rôle donne accès. Sélectionnez **Ouvrir** sur une carte pour accéder au module, ou recherchez une application dans la barre dédiée.

![Accueil et catalogue des applications](./captures-utilisation/02-applications.png)

Le compte contribuable dispose d'un accueil adapté à son espace personnel.

![Accueil du contribuable](./captures-utilisation/14-catalogue-contribuable.png)

### Tableau de bord

Le tableau de bord donne une vue synthétique des contribuables, obligations, échéances proches, retards et justificatifs. Sélectionnez une carte KPI pour ouvrir le module correspondant. Consultez les alertes prioritaires et les échéances affichées pour repérer les dossiers à traiter.

![Tableau de bord](./captures-utilisation/03-tableau-de-bord.png)

## 3. Gestion des contribuables <a id="gestion-contribuables"></a>

Ce module est réservé aux administrateurs et aux comptables.

1. Ouvrez **Contribuables**. Recherchez par nom ou NIU et affinez la liste avec les filtres disponibles.
2. Pour une nouvelle fiche, sélectionnez **Ajouter un contribuable**.
3. Renseignez les informations d'identification, les coordonnées, le NIU, l'activité, le régime et les informations de rattachement demandées.
4. Sélectionnez **Enregistrer**. Pour corriger une fiche existante, utilisez l'action de modification de sa ligne.
5. Les actions de suppression sont soumises aux droits du compte; vérifiez la fiche avant de confirmer.

![Liste des contribuables](./captures-utilisation/04-contribuables.png)

![Formulaire d'ajout d'un contribuable](./captures-utilisation/17-form-contribuable.png)

## 4. Obligations et types d'obligations <a id="obligations-types"></a>

Les administrateurs, comptables et responsables fiscaux peuvent gérer le suivi des obligations.

### Créer et suivre une obligation

1. Ouvrez **Déclaration**, puis **Obligations**.
2. Sélectionnez **Nouvelle obligation**.
3. Choisissez le contribuable et le type, puis indiquez l'année fiscale et la période.
4. Renseignez la date limite si elle est connue. Si elle reste vide, FiscalTrack la calcule selon la périodicité configurée pour le type.
5. Vous pouvez préciser l'organisme et le montant. Un justificatif peut être ajouté à la création ou déposé ensuite.
6. Enregistrez, puis utilisez la recherche et les filtres (contribuable, période, organisme, statut, échéance ou justificatif) pour retrouver l'obligation.

Le statut est calculé à partir de l'échéance et de la présence d'un justificatif. Les statuts visibles incluent notamment **À déclarer**, **En retard** et **Justificatif déposé**. L'ajout d'une pièce justificative met à jour le suivi.

![Liste et suivi des obligations](./captures-utilisation/05-declarations.png)

![Formulaire d'ajout d'une obligation](./captures-utilisation/18-form-obligation.png)

### Configurer les types d'obligations

Dans **Déclaration → Types d'obligations**, ajoutez un type en indiquant son libellé, sa périodicité et, si nécessaire, l'organisme par défaut. Le catalogue est ensuite proposé lors de la création d'une obligation.

![Catalogue des types d'obligations](./captures-utilisation/06-types-obligations.png)

![Formulaire d'ajout d'un type d'obligation](./captures-utilisation/19-form-type-obligation.png)

Les liens vers la DGI et la CNPS sont des raccourcis vers leurs sites. FiscalTrack ne réalise pas de télédéclaration et ne se synchronise pas directement avec ces organismes.

## 5. Documents et archives <a id="documents-archives"></a>

La mini-GED est accessible aux administrateurs et aux comptables.

### Ajouter un document

1. Ouvrez **Documents (GED)**, puis **Ajouter un document**.
2. Indiquez le nom, le type et le contribuable associé; le fournisseur et le montant sont facultatifs.
3. Joignez un fichier PDF, PNG ou JPG (10 Mo maximum par fichier), puis enregistrez. Plusieurs fichiers peuvent être sélectionnés lors d'un même ajout.
4. Recherchez un document par son nom, filtrez par contribuable ou type, puis utilisez les actions de la ligne pour le consulter, le modifier ou le télécharger.
5. Pour remplacer un fichier lors d'une modification, sélectionnez le nouveau fichier; laissez le champ vide pour conserver le fichier existant.

![Liste des documents](./captures-utilisation/07-documents-ged.png)

![Formulaire d'ajout d'un document](./captures-utilisation/20-form-document.png)

### Archiver et restaurer

- Depuis **Documents (GED)**, sélectionnez un document puis **Archiver** pour le déplacer hors de la liste active.
- Ouvrez **Archives** pour retrouver les pièces archivées. Sélectionnez **Restaurer** pour les remettre dans la GED active.
- La suppression définitive est réservée à l'administrateur et ne peut pas être annulée. Vérifiez la sélection avant de confirmer.

![Liste des archives](./captures-utilisation/08-archives.png)

## 6. Notifications <a id="notifications"></a>

Les notifications signalent les échéances proches (J−7), celles du jour et les retards. Ouvrez **Notifications** pour consulter les alertes. Une alerte peut être marquée comme lue; utilisez **Tout marquer comme lu** pour traiter la liste en une seule fois.

![Liste des notifications](./captures-utilisation/09-notifications.png)

Les contribuables consultent leurs propres alertes dans leur espace personnel.

## 7. Comptes utilisateurs <a id="comptes-utilisateurs"></a>

La gestion des comptes est réservée à l'administrateur.

1. Ouvrez **Comptes utilisateurs**, puis **Créer un compte**.
2. Renseignez le nom, le prénom, l'adresse e-mail, le rôle et le statut.
3. Pour un rôle **Contribuable**, associez le compte à la fiche contribuable correspondante.
4. Définissez le mot de passe initial selon la consigne affichée et créez le compte.
5. Pour suspendre, modifier ou supprimer un compte, utilisez les actions de sa ligne. Vérifiez le rôle et le statut avant d'enregistrer.

![Liste des comptes utilisateurs](./captures-utilisation/10-comptes-utilisateurs.png)

![Formulaire de création d'un compte](./captures-utilisation/21-form-compte.png)

## 8. Profil et paramètres <a id="profil-parametres"></a>

### Profil

Dans **Mon profil**, modifiez votre nom ou votre adresse e-mail et enregistrez. Vous pouvez aussi changer votre photo ou votre mot de passe. Pour le mot de passe, saisissez l'actuel, puis le nouveau et sa confirmation; le nouveau mot de passe doit comporter au moins huit caractères.

![Page de profil](./captures-utilisation/11-profil.png)

### Paramètres

Dans **Paramètres**, activez ou désactivez le mode sombre, la densité compacte, le badge de notifications et la priorité donnée aux retards. Les préférences d'affichage sont enregistrées sur l'appareil utilisé.

![Page des paramètres](./captures-utilisation/12-parametres.png)

## 9. Espace contribuable <a id="espace-contribuable"></a>

L'espace contribuable est limité aux informations du compte associé. Il permet de consulter ses obligations et leurs échéances, de télécharger les justificatifs disponibles, de lire les alertes et de modifier son mot de passe.

1. Depuis l'accueil, sélectionnez **Mon espace contribuable**.
2. Utilisez les raccourcis pour accéder aux obligations, justificatifs et alertes.
3. Téléchargez une pièce depuis la section **Mes justificatifs**. Les documents archivés ou associés à un autre contribuable ne sont pas accessibles.
4. Pour changer le mot de passe, remplissez les trois champs de sécurité puis enregistrez.
5. Pour demander un lien de réinitialisation lorsque le mot de passe est perdu, déconnectez-vous et utilisez **Mot de passe oublié ?** sur l'écran de connexion.

![Espace contribuable](./captures-utilisation/15-espace-contribuable.png)

## 10. Déconnexion et bonnes pratiques <a id="deconnexion-bonnes-pratiques"></a>

1. Sélectionnez **Se déconnecter** dans le menu ou l'espace personnel.
2. Confirmez la déconnexion dans la modale centrée. Pour rester connecté, choisissez **Annuler**.

![Confirmation de déconnexion](./captures-utilisation/16-modale-confirmation.png)

Pour protéger les données, ne partagez pas votre mot de passe, vérifiez le contribuable associé avant de déposer une pièce et relisez les sélections avant toute suppression définitive. En cas de doute sur un statut ou une échéance, contactez le responsable fiscal de votre organisation.
