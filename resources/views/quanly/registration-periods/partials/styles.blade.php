<style>
.enroll-page { display:grid; gap:18px; }
.enroll-heading { display:flex; align-items:center; justify-content:space-between; gap:18px; }
.enroll-heading h1, .enroll-page .page-header h1 { margin:0; font-size:clamp(24px,2.4vw,31px); letter-spacing:-.04em; }
.enroll-heading p:last-child { margin:6px 0 0; color:var(--mu); font-size:12px; }
.enroll-page .page-header { align-items:center; }
.enroll-eyebrow { margin:0 0 4px; color:var(--p); font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
.enroll-button { display:inline-flex; min-height:37px; align-items:center; justify-content:center; gap:6px; padding:0 12px; border:1px solid transparent; border-radius:9px; font:inherit; font-size:11px; font-weight:700; text-decoration:none; cursor:pointer; white-space:nowrap; transition:.15s ease; }
.enroll-primary { background:var(--p); color:#fff; }
.enroll-primary:hover { background:var(--p2); color:#fff; }
.enroll-secondary { border-color:var(--bd); background:var(--c); color:var(--mu); }
.enroll-secondary:hover { border-color:var(--p); color:var(--p); }
.enroll-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:11px; }
.enroll-stat { display:flex; align-items:center; gap:11px; min-height:80px; padding:13px; border:1px solid var(--bd); border-radius:12px; background:var(--c); }
.enroll-icon { display:grid; width:35px; height:35px; place-items:center; border-radius:10px; background:var(--pl); color:var(--p); font-size:16px; }
.enroll-stat small,.enroll-stat strong { display:block; }
.enroll-stat small { color:var(--mu); font-size:10px; }
.enroll-stat strong { margin-top:4px; color:var(--tx); font-size:21px; line-height:1; }
.enroll-card { padding:0; overflow:hidden; }
.enroll-filters { display:grid; grid-template-columns:minmax(220px,1fr) minmax(180px,.45fr) auto auto; align-items:end; gap:10px; padding:16px; }
.enroll-filters .form-field { margin:0; color:var(--mu); font-size:10px; font-weight:650; }
.enroll-filters input,.enroll-filters select { min-height:37px; margin-top:6px; font-size:11px; }
.enroll-filter-buttons { display:flex; gap:6px; }
.enroll-result-count { padding:5px 9px; border-radius:99px; background:var(--pl); color:var(--p); font-size:10px; font-weight:700; white-space:nowrap; }
.enroll-card-heading,.enroll-section-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:15px 18px; border-bottom:1px solid var(--bd); }
.enroll-card-heading h2,.enroll-section-heading h2 { margin:0; font-size:14px; }
.enroll-table { min-width:850px; }
.enroll-table th { font-size:9px; letter-spacing:.07em; text-transform:uppercase; }
.enroll-table td { vertical-align:middle; font-size:11px; }
.enroll-table td strong { display:block; color:var(--tx); font-size:11px; }
.enroll-table td small { display:block; margin-top:4px; color:var(--mu); font-size:9px; }
.enroll-progress { width:88px; height:5px; overflow:hidden; margin-top:6px; border-radius:99px; background:var(--pl); }
.enroll-progress i { display:block; height:100%; background:var(--p); }
.enroll-state { display:inline-flex; padding:5px 8px; border-radius:99px; font-size:9px; font-weight:700; white-space:nowrap; }
.enroll-state.is-open { background:var(--okb); color:var(--ok); }
.enroll-state.is-upcoming { background:var(--pl); color:var(--p); }
.enroll-state.is-closed,.enroll-state.is-expired { background:var(--wab); color:var(--wa); }
.enroll-actions { display:flex; justify-content:flex-end; gap:4px; white-space:nowrap; }
.enroll-actions form { display:inline-flex; margin:0; }
.enroll-action { display:inline-flex; min-height:28px; align-items:center; justify-content:center; padding:0 8px; border:1px solid var(--bd); border-radius:7px; background:var(--c); color:var(--mu); cursor:pointer; font:inherit; font-size:9px; font-weight:700; text-decoration:none; }
.enroll-action:hover:enabled { border-color:var(--p); background:var(--pl); color:var(--p); }
.enroll-action.is-danger { color:var(--er); }
.enroll-action.is-disabled { opacity:.45; cursor:not-allowed; }
.enroll-pagination { display:flex; justify-content:flex-end; padding:12px 18px; border-top:1px solid var(--bd); }
.enroll-empty { display:grid; justify-items:center; padding:40px 15px; text-align:center; }
.enroll-empty>span { color:var(--p); font-size:25px; }
.enroll-empty h3 { margin:8px 0 4px; font-size:13px; }
.enroll-empty p,.enroll-no-applications { color:var(--mu); font-size:11px; }
.enroll-alert { padding:11px 13px; border:1px solid var(--er); border-radius:9px; background:var(--erb); color:var(--er); font-size:11px; }
.enroll-form-card { padding:20px; }
.enroll-form-grid { grid-template-columns:repeat(2,minmax(0,1fr)); }
.enroll-form-grid .is-invalid { border-color:var(--er)!important; }
.enroll-required { color:var(--er); }
.enroll-help { color:var(--mu); font-size:10px; font-weight:400; }
.enroll-form-note { margin-top:14px; padding:10px 12px; border-radius:8px; background:var(--pl); color:var(--mu); font-size:10px; line-height:1.55; }
.enroll-detail-actions { display:flex; gap:8px; }
.enroll-detail-grid { display:grid; gap:14px; }
.enroll-detail-card { padding:18px; }
.enroll-detail-card h2 { margin:0; font-size:14px; }
.enroll-detail-card dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 18px; margin:12px 0 0; }
.enroll-detail-card dl>div { padding:10px 0; border-top:1px solid var(--bd); }
.enroll-detail-card dt { color:var(--mu); font-size:10px; }
.enroll-detail-card dd { margin:4px 0 0; color:var(--tx); font-size:11px; font-weight:650; }
@media(max-width:980px) { .enroll-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } .enroll-filters { grid-template-columns:1fr 1fr; } }
@media(max-width:650px) { .enroll-page { gap:14px; } .enroll-heading { align-items:flex-start; } .enroll-stats { gap:8px; } .enroll-stat { min-height:70px; padding:10px; } .enroll-filters { grid-template-columns:1fr; padding:13px; } .enroll-filter-buttons { width:100%; } .enroll-filter-buttons .enroll-button { flex:1; } .enroll-form-card { padding:14px; } .enroll-form-grid,.enroll-detail-card dl { grid-template-columns:1fr; } .enroll-detail-actions { flex-wrap:wrap; justify-content:flex-end; } }
</style>