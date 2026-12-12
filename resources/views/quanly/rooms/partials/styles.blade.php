<style>
.room-page { display: grid; gap: 18px; }
.room-eyebrow { margin: 0 0 4px; color: var(--p); font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
.room-page-head { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
.room-page-head h1, .room-page .page-header h1 { margin: 0; font-size: clamp(24px, 2.4vw, 31px); letter-spacing: -.04em; }
.room-page-head p:last-child { margin: 6px 0 0; color: var(--mu); font-size: 12px; }
.room-page .page-header { align-items: center; }
.rm-button { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; gap: 7px; padding: 0 13px; border: 1px solid transparent; border-radius: 9px; cursor: pointer; font: inherit; font-size: 11px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: .15s ease; }
.rm-button-primary { background: var(--p); color: #fff; box-shadow: 0 4px 11px rgba(29,78,216,.15); }
.rm-button-primary:hover { background: var(--p2); color: #fff; transform: translateY(-1px); }
.rm-button-secondary { border-color: var(--bd); background: var(--c); color: var(--mu); }
.rm-button-secondary:hover { border-color: var(--p); color: var(--p); }
.rm-alert { display: flex; align-items: center; gap: 9px; padding: 11px 13px; border: 1px solid; border-radius: 9px; font-size: 12px; }
.rm-alert-success { border-color: color-mix(in srgb, var(--ok) 28%, var(--bd)); background: var(--okb); color: var(--ok); }
.rm-alert-error { border-color: color-mix(in srgb, var(--er) 28%, var(--bd)); background: var(--erb); color: var(--er); }
.rm-stats { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 11px; }
.rm-stat-card { display: flex; min-height: 98px; align-items: flex-start; justify-content: space-between; gap: 8px; padding: 14px; border: 1px solid var(--bd); border-radius: 12px; background: var(--c); box-shadow: 0 5px 18px rgba(22,48,82,.035); }
.rm-stat-card p { margin: 0 0 9px; color: var(--mu); font-size: 10px; font-weight: 600; }
.rm-stat-card strong { color: var(--tx); font-size: 24px; line-height: 1; letter-spacing: -.04em; }
.rm-stat-card > div > span { margin-left: 5px; color: var(--mu); font-size: 9px; }
.rm-stat-icon { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 9px; font-size: 15px; font-weight: 800; }
.rm-tone-blue { background: var(--pl); color: var(--p); }
.rm-tone-green { background: var(--okb); color: var(--ok); }
.rm-tone-cyan { background: #e5f6f8; color: #16808c; }
.rm-tone-amber { background: var(--wab); color: var(--wa); }
.rm-tone-rose { background: var(--erb); color: var(--er); }
.rm-filter-card, .rm-table-card { padding: 0; overflow: hidden; }
.rm-section-heading { display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 15px 18px; }
.rm-section-heading h2 { margin: 0; font-size: 14px; }
.rm-section-heading p:not(.room-eyebrow) { margin: 5px 0 0; color: var(--mu); font-size: 10px; }
.rm-result-count { padding: 5px 9px; border-radius: 99px; background: var(--pl); color: var(--p); font-size: 10px; font-weight: 700; white-space: nowrap; }
.rm-filters { display: grid; grid-template-columns: minmax(190px,1.4fr) repeat(4,minmax(125px,1fr)) auto; align-items: end; gap: 10px; padding: 0 18px 17px; }
.rm-filters .form-field { min-width: 0; margin: 0; color: var(--mu); font-size: 10px; font-weight: 650; }
.rm-filters input, .rm-filters select { min-height: 37px; margin-top: 6px; font-size: 11px; }
.rm-search-field { min-width: 180px; }
.rm-filter-actions { display: flex; gap: 6px; }
.rm-filter-actions .rm-button { min-height: 37px; padding: 0 10px; }
.rm-list-heading { border-bottom: 1px solid var(--bd); }
.rm-room-table { min-width: 1030px; }
.rm-room-table th { font-size: 9px; letter-spacing: .07em; text-transform: uppercase; }
.rm-room-table td { vertical-align: top; font-size: 11px; }
.rm-room-table td > strong { display: block; color: var(--tx); font-size: 11px; }
.rm-room-table td > small { display: block; margin-top: 4px; color: var(--mu); font-size: 9px; }
.rm-room-cell { display: flex; min-width: 190px; gap: 9px; }
.rm-room-cell > div > strong { display: block; color: var(--tx); font-size: 11px; }
.rm-room-cell small i { padding: 0 2px; color: var(--mu); font-style: normal; }
.rm-room-mark { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 1px solid var(--bd); border-radius: 9px; background: var(--pl); color: var(--p); font-size: 10px; font-weight: 800; }
.rm-description { display: block; max-width: 200px; margin-top: 5px; color: var(--mu); font-size: 9px; line-height: 1.45; }
.rm-residents { margin-top: 7px; }
.rm-residents summary { width: fit-content; color: var(--p); cursor: pointer; font-size: 9px; font-weight: 700; }
.rm-residents ul { display: grid; gap: 4px; margin: 7px 0 0; padding-left: 12px; color: var(--mu); }
.rm-residents li { font-size: 9px; }
.rm-residents li span { color: var(--mu); }
.rm-capacity { display: flex; align-items: baseline; gap: 4px; white-space: nowrap; }
.rm-capacity strong { color: var(--tx); font-size: 12px; }
.rm-capacity span { color: var(--mu); font-size: 9px; }
.rm-progress { width: 76px; height: 5px; overflow: hidden; margin-top: 8px; border-radius: 99px; background: var(--bd); }
.rm-progress span { display: block; height: 100%; border-radius: inherit; background: var(--p2); }
.rm-progress span.is-full { background: #e1a52d; }
.rm-room-table .rm-price { white-space: nowrap; }
.rm-status { display: inline-flex; align-items: center; gap: 6px; padding: 5px 8px; border-radius: 99px; font-size: 9px; font-weight: 750; white-space: nowrap; }
.rm-status i { width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
.rm-status-green { background: var(--okb); color: var(--ok); }
.rm-status-blue { background: var(--pl); color: var(--p); }
.rm-status-amber { background: var(--wab); color: var(--wa); }
.rm-status-red { background: var(--erb); color: var(--er); }
.rm-actions { display: flex; justify-content: flex-end; gap: 4px; }
.rm-actions form { display: inline-flex; margin: 0; }
.rm-action { display: inline-flex; min-height: 28px; align-items: center; justify-content: center; padding: 0 8px; border: 1px solid var(--bd); border-radius: 7px; background: var(--c); color: var(--mu); cursor: pointer; font: inherit; font-size: 9px; font-weight: 700; text-decoration: none; }
.rm-action:hover:enabled { border-color: var(--p); background: var(--pl); color: var(--p); }
.rm-action-danger:hover:enabled { border-color: var(--er); background: var(--erb); color: var(--er); }
.rm-action:disabled { cursor: not-allowed; opacity: .42; }
.rm-pagination { display: flex; justify-content: flex-end; padding: 13px 18px; border-top: 1px solid var(--bd); font-size: 11px; }
.rm-empty { display: grid; justify-items: center; padding: 45px 18px; text-align: center; }
.rm-empty > span { display: grid; width: 46px; height: 46px; place-items: center; border-radius: 13px; background: var(--pl); color: var(--p); font-size: 25px; }
.rm-empty h3 { margin: 13px 0 4px; color: var(--tx); font-size: 13px; }
.rm-empty p { margin: 0 0 14px; color: var(--mu); font-size: 11px; }
.rm-form-card { padding: 20px; }
.rm-form-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
.rm-form-grid .form-field textarea { min-height: 88px; resize: vertical; }
.rm-form-grid .is-invalid { border-color: var(--er) !important; }
.rm-required { color: var(--er); }
.rm-field-help { color: var(--mu); font-size: 10px; font-weight: 400; line-height: 1.45; }
.rm-description-field { grid-column: 1 / -1; }
.rm-detail-actions { display: flex; gap: 8px; }
.rm-code-heading { display: inline-block; margin-left: 7px; color: var(--mu); font-size: 13px; font-weight: 600; letter-spacing: 0; }
.rm-detail-grid { display: grid; grid-template-columns: minmax(0,1.2fr) minmax(290px,.8fr); gap: 14px; }
.rm-detail-card { padding: 18px; }
.rm-detail-card h2 { margin: 0; font-size: 14px; }
.rm-detail-card dl { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 0 18px; margin: 12px 0 0; }
.rm-detail-card dl > div { padding: 11px 0; border-top: 1px solid var(--bd); }
.rm-detail-card dt { color: var(--mu); font-size: 10px; }
.rm-detail-card dd { margin: 4px 0 0; color: var(--tx); font-size: 11px; font-weight: 650; }
.rm-detail-card .rm-detail-description { grid-column: 1 / -1; }
.rm-section-heading .rm-detail-count { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 50%; background: var(--pl); color: var(--p); font-size: 11px; font-weight: 800; }
.rm-no-residents { padding: 20px 0; color: var(--mu); font-size: 11px; }
.rm-resident-list { display: grid; gap: 10px; margin: 14px 0 0; padding: 0; list-style: none; }
.rm-resident-list li { display: flex; align-items: center; gap: 9px; padding: 9px; border: 1px solid var(--bd); border-radius: 9px; }
.rm-student-avatar { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 50%; background: var(--pl); color: var(--p); font-weight: 800; }
.rm-resident-list strong, .rm-resident-list small { display: block; }
.rm-resident-list strong { color: var(--tx); font-size: 10px; }
.rm-resident-list small { margin-top: 3px; color: var(--mu); font-size: 9px; }
@media(max-width:1200px) {
    .rm-stats { grid-template-columns: repeat(3,minmax(0,1fr)); }
    .rm-filters { grid-template-columns: repeat(3,minmax(0,1fr)); }
    .rm-search-field { grid-column: span 2; }
    .rm-filter-actions { grid-column: 1 / -1; }
}
@media(max-width:720px) {
    .room-page { gap: 14px; }
    .room-page-head { align-items: flex-start; }
    .room-page-head h1, .room-page .page-header h1 { font-size: 24px; }
    .room-page-head p:last-child { max-width: 340px; font-size: 10px; line-height: 1.55; }
    .rm-stats { grid-template-columns: repeat(2,minmax(0,1fr)); gap: 8px; }
    .rm-stat-card { min-height: 86px; padding: 11px; }
    .rm-stat-card p { font-size: 9px; }
    .rm-stat-card strong { font-size: 21px; }
    .rm-section-heading { padding: 13px; }
    .rm-filters { grid-template-columns: repeat(2,minmax(0,1fr)); padding: 0 13px 13px; }
    .rm-search-field, .rm-filter-actions { grid-column: 1 / -1; }
    .rm-filter-actions .rm-button { flex: 1; }
    .rm-form-card { padding: 14px; }
    .rm-form-grid { grid-template-columns: 1fr; }
    .rm-description-field { grid-column: auto; }
    .rm-detail-grid { grid-template-columns: 1fr; }
    .rm-detail-card dl { grid-template-columns: 1fr 1fr; }
    .rm-detail-actions { flex-wrap: wrap; justify-content: flex-end; }
}
</style>