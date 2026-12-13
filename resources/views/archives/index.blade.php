@extends('layouts.app')

@section('title', 'Archives')
@section('crumb', 'FiscalTrack / Gestion / Archives')

@section('content')
    <section class="section" id="sec-archives">
      <div class="section-head">
        <div><h2>Archives</h2><p>Documents archivés — restaurez-les ou supprimez-les définitivement.</p></div>
      </div>
      <div class="panel">
        <div class="panel-head archives-panel-head">
          <div><h3>Documents archivés</h3></div>
          <div class="toolbar archives-toolbar">
            <button type="button" class="btn btn-ghost" onclick="runDocumentBulk('restore','archiveTbody')">Restaurer la sélection</button>
            @if(isset($authUser) && $authUser['role'] === 'admin')
              <button type="button" class="btn btn-ghost" onclick="runDocumentBulk('delete','archiveTbody')">Supprimer la sélection</button>
            @endif
            <div class="search-box"><svg><use href="#i-search"/></svg><input placeholder="Rechercher un document archivé…" id="archiveSearch"></div>
            <button class="reset-btn" title="Réinitialiser le tableau" onclick="resetArchives()"><svg><use href="#i-refresh"/></svg>Réinitialiser</button>
          </div>
        </div>
        <div class="archives-table-scroll" role="region" aria-label="Liste des documents archivés" tabindex="0">
        <table class="archives-table">
          <thead><tr><th><input type="checkbox" aria-label="Tout sélectionner" onchange="toggleDocumentSelection('archiveTbody',this.checked)"></th><th>Document</th><th>Contribuable</th><th>Fournisseur</th><th>Montant</th><th>Archivé le</th><th></th></tr></thead>
          <tbody id="archiveTbody"></tbody>
        </table>
        </div>
      </div>
      <div class="count-below" id="archiveCount">— résultats</div>
    </section>

    <!-- ===== DECLARATIONS ===== -->

@endsection

@push('scripts')
<script>
renderArchives();
</script>
@endpush
