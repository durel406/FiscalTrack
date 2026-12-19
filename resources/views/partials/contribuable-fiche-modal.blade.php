<style>
  #ov-modalContribuableFiche .modal {
    width: min(880px, 100%);
  }
  #ov-modalContribuableFiche .modal-body {
    max-height: 72vh;
    gap: 16px;
  }
  .fiche-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
  }
  .fiche-kpi {
    background: var(--bg-subtle);
    border: 1px solid var(--line);
    border-radius: 6px;
    padding: 10px 12px;
  }
  .fiche-kpi-val {
    font-size: 18px;
    font-weight: 700;
    color: var(--text-900);
    line-height: 1.15;
  }
  .fiche-kpi-lbl {
    font-size: 11px;
    color: var(--text-600);
    margin-top: 3px;
  }
  .fiche-section {
    border: 1px solid var(--line);
    border-radius: 6px;
    overflow: hidden;
    background: var(--surface);
  }
  .fiche-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 10px 14px;
    background: var(--bg-subtle);
    border-bottom: 1px solid var(--line);
    font-size: 12.5px;
    font-weight: 700;
    color: var(--text-900);
  }
  .fiche-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px 16px;
    padding: 14px;
  }
  .fiche-info-item {
    min-width: 0;
  }
  .fiche-info-item.full {
    grid-column: 1 / -1;
  }
  .fiche-info-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--text-400);
    margin-bottom: 2px;
  }
  .fiche-info-value {
    font-size: 13px;
    color: var(--text-900);
    word-break: break-word;
  }
  .fiche-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 12px 14px;
  }
  .fiche-alert-item {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 10px 12px;
    border: 1px solid var(--line);
    border-radius: 6px;
    background: var(--bg-subtle);
  }
  .fiche-alert-item.is-late {
    border-color: #f2c9c9;
    background: var(--red-bg);
  }
  .fiche-table-wrap {
    overflow-x: auto;
  }
  .fiche-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  .fiche-table th {
    padding: 8px 10px;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: .04em;
    color: var(--table-header-text);
    background: var(--table-header-bg);
    border-bottom: 1px solid var(--table-header-border);
    text-align: left;
    white-space: nowrap;
  }
  .fiche-table td {
    padding: 8px 10px;
    border-bottom: 1px solid var(--line);
    color: var(--text-900);
    vertical-align: middle;
  }
  .fiche-table tr:last-child td {
    border-bottom: none;
  }
  .fiche-empty {
    padding: 12px 14px;
    font-size: 12.5px;
    color: var(--text-400);
  }
  @media (max-width: 680px) {
    .fiche-kpis {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .fiche-info-grid {
      grid-template-columns: 1fr;
    }
  }
</style>

<div class="overlay" id="ov-modalContribuableFiche">
  <div class="modal">
    <div class="modal-head">
      <div>
        <h3 id="ficheContribTitle">Fiche du contribuable</h3>
        <div id="ficheContribSubtitle" style="font-size:12px;color:var(--text-600);margin-top:2px;">Chargement…</div>
      </div>
      <button class="mini-btn" type="button" onclick="closeModal('modalContribuableFiche')"><svg><use href="#i-x"/></svg></button>
    </div>
    <div class="modal-body" id="ficheContribBody">
      <div class="fiche-empty">Chargement des informations du contribuable…</div>
    </div>
    <div class="modal-foot">
      <a class="btn btn-primary" id="ficheDownloadPdfBtn" href="#" style="text-decoration:none;"><svg><use href="#i-download"/></svg>Télécharger la fiche (PDF)</a>
      <button class="btn btn-ghost" id="ficheExportExcelBtn" type="button" onclick="exportCurrentContribuableFicheExcel()"><svg><use href="#i-download"/></svg>Exporter Excel</button>
      <button class="btn btn-ghost" type="button" onclick="closeModal('modalContribuableFiche')">Fermer</button>
    </div>
  </div>
</div>
