@extends('layouts.app')

@section('title', 'Comptes utilisateurs')
@section('crumb', 'FiscalTrack / Administration / Comptes')

@section('content')
    <section class="section" id="sec-comptes">
      <div class="section-head">
        <div><h2>Comptes utilisateurs</h2><p>Gérer les accès des membres du cabinet et des contribuables.</p></div>
        @if(isset($authUser) && $authUser['role'] === 'admin')
          <button class="btn btn-primary" onclick="openAddUser()"><svg><use href="#i-plus"/></svg>Créer un compte</button>
        @endif
      </div>
      <div class="panel">
        <div class="panel-head users-panel-head">
          <div><h3>Comptes actifs</h3><div class="sub" id="userCount">— résultats</div></div>
          <div class="toolbar users-toolbar">
            @if(isset($authUser) && $authUser['role'] === 'admin')
              <button type="button" class="btn btn-ghost" onclick="runUserBulkDelete()">Supprimer la sélection</button>
            @endif
            <div class="search-box"><svg><use href="#i-search"/></svg><input placeholder="Rechercher un compte…" id="userSearch"></div>
            <button class="reset-btn" title="Réinitialiser le tableau" onclick="resetUsers()"><svg><use href="#i-refresh"/></svg>Réinitialiser</button></div>
        </div>
        <div class="users-table-scroll" role="region" aria-label="Liste des comptes utilisateurs" tabindex="0">
        <table class="users-table">
          <thead><tr>
            @if(isset($authUser) && $authUser['role'] === 'admin')
              <th><input type="checkbox" aria-label="Tout sélectionner" onchange="toggleTableSelection('userTbody','.user-select',this.checked)"></th>
            @endif
            <th>Utilisateur</th><th>Email</th><th>Rôle</th><th>Statut</th><th></th></tr></thead>
          <tbody id="userTbody"></tbody>
        </table>
        </div>
      </div>
    </section>


<div class="overlay" id="ov-modalUser">
  <div class="modal">
    <div class="modal-head"><h3 id="modalUserTitle">Créer un compte utilisateur</h3><button class="mini-btn" onclick="closeModal('modalUser')"><svg><use href="#i-x"/></svg></button></div>
    <div class="modal-body">
      <div class="field-row">
        <div class="field"><label>Nom</label><input id="f-user-nom" placeholder="Nom"></div>
        <div class="field"><label>Prénom</label><input id="f-user-prenom" placeholder="Prénom"></div>
      </div>
      <div class="field"><label>Email</label><input id="f-user-email" type="email" placeholder="prenom.nom@fiscaltrack.test"></div>
      <div class="field-row">
        <div class="field"><label>Rôle</label>
          <select id="f-user-role" onchange="onUserRoleChange()" required>
            <option value="" selected>Sélectionner un rôle</option>
            <option value="Comptable">Comptable</option>
            <option value="Responsable fiscal">Responsable fiscal</option>
            <option value="Administrateur">Administrateur</option>
            <option value="Contribuable">Contribuable</option>
          </select>
        </div>
        <div class="field"><label>Statut</label>
          <select id="f-user-statut" required>
            <option value="" selected>Sélectionner un statut</option>
            <option value="Actif">Actif</option>
            <option value="Suspendu">Suspendu</option>
          </select>
        </div>
      </div>
      <div class="field" id="userContribuableField" style="display:none;">
        <label>Fiche contribuable associée</label>
        <select id="f-user-contrib" onchange="onUserContribuableChange()">
          <option value="">Sélectionner un contribuable</option>
          @foreach($initialContribuables as $contribuable)
            <option value="{{ $contribuable->id }}" data-email="{{ $contribuable->email }}" data-name="{{ $contribuable->nom_raison_sociale ?: $contribuable->nom }}">
              {{ $contribuable->nom_raison_sociale ?: $contribuable->nom }} — {{ $contribuable->email ?: 'sans e-mail' }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="field" id="userPasswordField"><label>Mot de passe initial</label><input id="f-user-pass" type="password" placeholder="Au moins 8 caractères">
        <small id="userPasswordHint">Pour un compte contribuable, le mot de passe saisi sera envoyé par e-mail avec le lien de connexion.</small>
      </div>
    </div>
    <div class="modal-foot"><button class="btn btn-ghost" onclick="closeModal('modalUser')">Annuler</button><button class="btn btn-primary" id="modalUserSaveBtn" onclick="submitUser()">Créer le compte</button></div>
  </div>
</div>

@endsection

@push('scripts')
<script>
renderUsers();
</script>
@endpush
