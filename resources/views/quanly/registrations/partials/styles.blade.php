<style>
.review-grid { display:grid; grid-template-columns:minmax(0,1fr) minmax(320px,.9fr); gap:14px; align-items:start; }
.review-decisions { display:grid; gap:12px; }
.review-grid .enroll-detail-card { padding:18px; }
.review-grid .enroll-detail-card h2 { margin:0; font-size:14px; }
.review-grid .enroll-detail-card dl { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:0 16px; margin:12px 0 0; }
.review-grid .enroll-detail-card dl>div { padding:10px 0; border-top:1px solid var(--bd); }
.review-grid .enroll-detail-card dt { color:var(--mu); font-size:10px; }
.review-grid .enroll-detail-card dd { margin:4px 0 0; color:var(--tx); font-size:11px; font-weight:650; overflow-wrap:anywhere; }
.review-grid .review-wide { grid-column:1/-1; }
.review-help { margin:7px 0 14px; color:var(--mu); font-size:10px; line-height:1.55; }
.review-form { display:grid; gap:12px; margin-top:12px; }
.review-form .form-field { margin:0; color:var(--mu); font-size:10px; font-weight:650; }
.review-form .form-field input,.review-form .form-field select,.review-form .form-field textarea { margin-top:6px; }
.review-form .form-field textarea { min-height:78px; resize:vertical; }
.review-date-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
.review-form .is-invalid { border-color:var(--er)!important; }
.review-form .is-reject { justify-self:start; color:var(--er); }
@media(max-width:900px) { .review-grid { grid-template-columns:1fr; } }
@media(max-width:600px) { .review-grid .enroll-detail-card dl,.review-date-grid { grid-template-columns:1fr; } }
</style>