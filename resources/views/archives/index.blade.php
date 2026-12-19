@extends('layouts.app')

@section('title', 'Archives (Corbeille)')
@section('crumb', 'FiscalTrack / Gestion / Archives')

@section('content')
  {{-- Section principale : corbeille unifiée (documents, contribuables, obligations, types, comptes) --}}
  <section class="section" id="sec-archives">
    <div class="section-head">
      <div>
        <h2>Archives (Corbeille)</h2>
        <p>Éléments archivés ou supprimés — restaurez-les ou supprimez-les définitivement.</p>
      </div>
    </div>

    {{-- Compteurs cliquables par catégorie d'éléments en corbeille --}}
    <div class="trash-tabs" id="trashCategoryTabs" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;"></div>

    <div class="panel">
      <div class="panel-head archives-panel-head">
        <div>
          <h3>Éléments dans la corbeille</h3>
          <div class="sub">Restaurez un élément vers son module ou supprimez-le définitivement (administrateur uniquement).</div>
        </div>
        <div class="toolbar archives-toolbar" style="flex-wrap:wrap;">
          <button type="button" class="btn btn-ghost" onclick="runTrashBulk('restore')">Restaurer la sélection</button>
          @if(isset($authUser) && $authUser['role'] === 'admin')
            <button type="button" class="btn btn-ghost" onclick="runDocumentBulk('delete','archiveTbody')">Supprimer la sélection</button>
            <button type="button" class="btn btn-ghost" style="color:var(--red);" onclick="emptyTrash()">Vider la corbeille</button>
          @endif
          <select class="filter-select" id="archiveFilterType" aria-label="Filtrer par catégorie">
            <option value="">Toutes catégories</option>
            <option value="document">Documents</option>
            <option value="contribuable">Contribuables</option>
            <option value="obligation">Obligations</option>
            <option value="tracked_doc_type">Types d’obligations</option>
            <option value="user">Comptes utilisateurs</option>
          </select>
          <div class="search-box"><svg><use href="#i-search"/></svg><input placeholder="Rechercher dans les archives…" id="archiveSearch"></div>
          <button class="reset-btn" title="Réinitialiser le tableau" onclick="resetArchives()"><svg><use href="#i-refresh"/></svg>Réinitialiser</button>
        </div>
      </div>
      <div class="archives-table-scroll" role="region" aria-label="Liste des éléments archivés ou supprimés" tabindex="0">
        <table class="archives-table">
          <thead>
            <tr>
              <th><input type="checkbox" aria-label="Tout sélectionner" onchange="toggleTableSelection('archiveTbody','.trash-select',this.checked)"></th>
              <th>Type</th>
              <th>Élément</th>
              <th>Détails</th>
              <th>Archivé / supprimé le</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="archiveTbody"></tbody>
        </table>
      </div>
    </div>
    <div class="count-below" id="archiveCount">— résultats</div>
  </section>
@endsection

@push('scripts')
<script>
renderArchives();
</script>
@endpush
