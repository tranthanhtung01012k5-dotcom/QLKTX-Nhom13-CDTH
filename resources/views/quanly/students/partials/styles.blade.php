<style>
.student-page { display: grid; gap: 18px; }
.student-eyebrow { margin: 0 0 4px; color: var(--p); font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
.student-page-head { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
.student-page-head h1, .student-page .page-header h1 { margin: 0; font-size: clamp(24px, 2.4vw, 31px); letter-spacing: -.04em; }
.student-page-head p:last-child { margin: 6px 0 0; color: var(--mu); font-size: 12px; }
.student-page .page-header { align-items: center; }
.st-button { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; gap: 7px; padding: 0 13px; border: 1px solid transparent; border-radius: 9px; cursor: pointer; font: inherit; font-size: 11px; font-weight: 700; text-decoration: none; white-space: nowrap; transition: .15s ease; }
.st-button-primary { background: var(--p); color: #fff; box-shadow: 0 4px 11px rgba(29,78,216,.15); }
.st-button-primary:hover { background: var(--p2); color: #fff; transform: translateY(-1px); }
.st-button-secondary { border-color: var(--bd); background: var(--c); color: var(--mu); }
.st-button-secondary:hover { border-color: var(--p); color: var(--p); }
.st-alert { display: flex; align-items: center; gap: 9px; padding: 11px 13px; border: 1px solid var(--er); border-radius: 9px; background: var(--erb); color: var(--er); font-size: 12px; }
.st-stats { display: grid; grid-template-columns: repeat(4,minmax(0,1fr)); gap: 11px; }
.st-stat { display: flex; min-height: 94px; align-items: flex-start; justify-content: space-between; gap: 8px; padding: 14px; border: 1px solid var(--bd); border-radius: 12px; background: var(--c); box-shadow: 0 5px 18px rgba(22,48,82,.035); }
.st-stat p { margin: 0 0 9px; color: var(--mu); font-size: 10px; font-weight: 600; }
.st-stat strong { color: var(--tx); font-size: 24px; line-height: 1; letter-spacing: -.04em; }
.st-stat > div > span { margin-left: 5px; color: var(--mu); font-size: 9px; }
.st-stat-icon { display: grid; width: 30px; height: 30px; place-items: center; border-radius: 9px; font-size: 15px; font-weight: 800; }
.st-tone-blue { background: var(--pl); color: var(--p); }
.st-tone-green { background: var(--okb); color: var(--ok); }
.st-tone-amber { background: var(--wab); color: var(--wa); }
.st-tone-cyan { background: #e5f6f8; color: #16808c; }
.st-filter-card, .st-table-card { padding: 0; overflow: hidden; }
.st-section-head { display: flex; align-items: center; justify-content: space-between; gap: 15px; padding: 15px 18px; }
.st-section-head h2 { margin: 0; font-size: 14px; }
.st-section-head p:not(.student-eyebrow) { margin: 5px 0 0; color: var(--mu); font-size: 10px; }
.st-count { padding: 5px 9px; border-radius: 99px; background: var(--pl); color: var(--p); font-size: 10px; font-weight: 700; white-space: nowrap; }
.st-filters { display: grid; grid-template-columns: minmax(220px,1fr) minmax(175px,.5fr) auto; align-items: end; gap: 10px; padding: 0 18px 17px; }
.st-filters .form-field { min-width: 0; margin: 0; color: var(--mu); font-size: 10px; font-weight: 650; }
.st-filters input, .st-filters select { min-height: 37px; margin-top: 6px; font-size: 11px; }
.st-filter-actions { display: flex; gap: 6px; }
.st-filter-actions .st-button { min-height: 37px; padding: 0 11px; }
.st-list-head { border-bottom: 1px solid var(--bd); }
.st-table { min-width: 970px; }
.st-table th { font-size: 9px; letter-spacing: .07em; text-transform: uppercase; }
.st-table td { vertical-align: middle; font-size: 11px; }
.st-table td > strong { display: block; color: var(--tx); font-size: 10px; }
.st-table td > small { display: block; margin-top: 4px; color: var(--mu); font-size: 9px; }
.st-person-cell { display: flex; min-width: 185px; align-items: center; gap: 9px; }
.st-person-cell > span:last-child { min-width: 0; }
.st-person-cell strong, .st-person-cell small { display: block; }
.st-person-cell strong { color: var(--tx); font-size: 11px; }
.st-person-cell small { margin-top: 4px; color: var(--mu); font-size: 9px; }
.st-avatar { display: grid; width: 34px; height: 34px; flex: 0 0 34px; place-items: center; border: 1px solid var(--bd); border-radius: 50%; background: var(--pl); color: var(--p); font-size: 11px; font-weight: 800; }
.st-table .st-contact { color: var(--p); font-size: 10px; text-decoration: none; }
.st-table .st-contact:hover { text-decoration: underline; }
.st-room-empty { display: inline-block; padding: 5px 8px; border-radius: 99px; background: var(--wab); color: var(--wa); font-size: 9px; font-weight: 700; }
.st-account-badge { display: inline-flex; padding: 4px 7px; border-radius: 99px; background: var(--wab); color: var(--wa); font-size: 9px; font-weight: 700; white-space: nowrap; }
.st-account-badge.is-linked { background: var(--okb); color: var(--ok); }
.st-actions { display: flex; justify-content: flex-end; gap: 4px; white-space: nowrap; }
.st-actions form { display: inline-flex; margin: 0; }
.st-action { display: inline-flex; min-height: 28px; align-items: center; justify-content: center; padding: 0 8px; border: 1px solid var(--bd); border-radius: 7px; background: var(--c); color: var(--mu); cursor: pointer; font: inherit; font-size: 9px; font-weight: 700; text-decoration: none; }
.st-action:hover:enabled { border-color: var(--p); background: var(--pl); color: var(--p); }
.st-action-danger:hover:enabled { border-color: var(--er); background: var(--erb); color: var(--er); }
.st-action:disabled { cursor: not-allowed; opacity: .42; }
.st-pagination { display: flex; justify-content: flex-end; padding: 13px 18px; border-top: 1px solid var(--bd); font-size: 11px; }
.st-empty { display: grid; justify-items: center; padding: 45px 18px; text-align: center; }
.st-empty > span { display: grid; width: 46px; height: 46px; place-items: center; border-radius: 13px; background: var(--pl); color: var(--p); font-size: 25px; }
.st-empty h3 { margin: 13px 0 4px; color: var(--tx); font-size: 13px; }
.st-empty p { margin: 0 0 14px; color: var(--mu); font-size: 11px; }
.st-form-card { padding: 20px; }
.st-form-grid { grid-template-columns: repeat(2,minmax(0,1fr)); }
.st-form-grid .form-field textarea { min-height: 76px; resize: vertical; }
.st-form-grid .is-invalid { border-color: var(--er) !important; }
.st-required { color: var(--er); }
.st-field-help { color: var(--mu); font-size: 10px; font-weight: 400; line-height: 1.45; }
.st-room-field, .st-address-field { grid-column: 1 / -1; }
.st-form-notice { margin-bottom: 16px; padding: 11px 13px; border: 1px solid var(--bd); border-radius: 9px; background: var(--pl); color: var(--mu); font-size: 11px; line-height: 1.55; }
.st-form-notice strong { color: var(--tx); }
.st-detail-actions { display: flex; gap: 8px; }
.st-detail-grid { display: grid; grid-template-columns: minmax(0,1.15fr) minmax(280px,.85fr); gap: 14px; align-items: start; }
.st-detail-side { display: grid; gap: 12px; }
.st-detail-card { padding: 18px; }
.st-detail-card h2 { margin: 0; font-size: 14px; }
.st-detail-card dl { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 0 18px; margin: 12px 0 0; }
.st-detail-card dl > div { padding: 10px 0; border-top: 1px solid var(--bd); }
.st-detail-card dt { color: var(--mu); font-size: 10px; }
.st-detail-card dd { margin: 4px 0 0; color: var(--tx); font-size: 11px; font-weight: 650; overflow-wrap: anywhere; }
.st-detail-card .st-detail-wide { grid-column: 1 / -1; }
.st-current-room { display: flex; align-items: center; gap: 10px; margin-top: 13px; padding: 11px; border: 1px solid var(--bd); border-radius: 9px; }
.st-room-symbol { display: grid; width: 34px; height: 34px; place-items: center; border-radius: 9px; background: var(--pl); color: var(--p); font-size: 17px; }
.st-current-room strong, .st-current-room small { display: block; }
.st-current-room strong { color: var(--tx); font-size: 10px; }
.st-current-room small { margin-top: 4px; color: var(--mu); font-size: 9px; }
.st-no-room { margin: 12px 0 0; color: var(--mu); font-size: 11px; }
.st-account-detail { display: grid; justify-items: start; gap: 7px; margin-top: 12px; }
.st-account-detail strong { color: var(--tx); font-size: 11px; }
.st-account-detail small { color: var(--mu); font-size: 9px; }
.st-history-grid { display: grid; gap: 7px; margin-top: 12px; }
.st-history-grid span { display: flex; justify-content: space-between; gap: 10px; padding-bottom: 7px; border-bottom: 1px solid var(--bd); color: var(--mu); font-size: 10px; }
.st-history-grid b { color: var(--tx); }
@media(max-width:1100px) { .st-stats { grid-template-columns: repeat(2,minmax(0,1fr)); } }
@media(max-width:760px) {
    .student-page { gap: 14px; }
    .student-page-head { align-items: flex-start; }
    .student-page-head h1, .student-page .page-header h1 { font-size: 24px; }
    .student-page-head p:last-child { max-width: 340px; font-size: 10px; line-height: 1.55; }
    .st-section-head { padding: 13px; }
    .st-filters { grid-template-columns: 1fr; padding: 0 13px 13px; }
    .st-filter-actions .st-button { flex: 1; }
    .st-form-card { padding: 14px; }
    .st-form-grid { grid-template-columns: 1fr; }
    .st-room-field, .st-address-field { grid-column: auto; }
    .st-detail-grid { grid-template-columns: 1fr; }
    .st-detail-card dl { grid-template-columns: 1fr 1fr; }
    .st-detail-actions { flex-wrap: wrap; justify-content: flex-end; }
}
</style>