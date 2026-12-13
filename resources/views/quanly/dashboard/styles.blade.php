<style>
.dashboard-page { display:grid; gap:18px; }
.dashboard-header { margin-bottom:0; }
.dashboard-eyebrow { margin:0 0 5px; color:var(--p); font-size:10px; font-weight:800; letter-spacing:.12em; text-transform:uppercase; }
.dashboard-header-actions { display:flex; align-items:center; gap:10px; }
.dashboard-date { color:var(--mu); font-size:11px; font-weight:600; }
.dashboard-hero { display:flex; align-items:center; justify-content:space-between; gap:22px; min-height:192px; padding:25px 30px; overflow:hidden; border:1px solid color-mix(in srgb,var(--p) 23%,var(--bd)); border-radius:16px; background:radial-gradient(circle at 80% 20%,color-mix(in srgb,var(--p2) 12%,transparent),transparent 36%),linear-gradient(115deg,var(--c),color-mix(in srgb,var(--pl) 65%,var(--c))); }
.dashboard-hero-copy { max-width:700px; }
.dashboard-hero-label { display:inline-flex; align-items:center; gap:7px; color:var(--ok); font-size:10px; font-weight:750; }
.dashboard-hero-label::before { width:7px; height:7px; border-radius:50%; background:var(--ok); content:""; box-shadow:0 0 0 4px var(--okb); }
.dashboard-hero h2 { margin:10px 0 6px; color:var(--tx); font-size:clamp(20px,2.2vw,28px); letter-spacing:-.04em; }
.dashboard-hero p { max-width:550px; color:var(--mu); font-size:12px; }
.dashboard-hero-actions { display:flex; align-items:center; gap:16px; margin-top:18px; }
.dashboard-text-link,.dashboard-panel-heading>a { color:var(--p); font-size:11px; font-weight:700; text-decoration:none; }
.dashboard-text-link:hover,.dashboard-panel-heading>a:hover { text-decoration:underline; }
.dashboard-occupancy { display:grid; flex:none; justify-items:center; gap:7px; }
.dashboard-occupancy-ring { display:grid; width:126px; aspect-ratio:1; place-items:center; border-radius:50%; background:conic-gradient(var(--p2) var(--occupancy),var(--pl) 0); }
.dashboard-occupancy-value { display:grid; width:98px; aspect-ratio:1; align-content:center; justify-items:center; border-radius:50%; background:var(--c); }
.dashboard-occupancy-value strong { color:var(--p); font-size:22px; letter-spacing:-.04em; }
.dashboard-occupancy-value span,.dashboard-occupancy>p { color:var(--mu); font-size:9px; }
.dashboard-stats { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:12px; }
.dashboard-stat { position:relative; display:flex; align-items:center; gap:11px; min-width:0; min-height:94px; padding:14px; border:1px solid var(--bd); border-radius:12px; background:var(--c); color:var(--tx); text-decoration:none; transition:transform .16s ease,border-color .16s ease,box-shadow .16s ease; }
.dashboard-stat:hover { transform:translateY(-2px); border-color:color-mix(in srgb,var(--p2) 40%,var(--bd)); box-shadow:0 8px 22px rgba(20,50,100,.08); }
.dashboard-stat.is-attention { border-color:color-mix(in srgb,var(--wa) 38%,var(--bd)); }
.dashboard-stat-icon { display:grid; flex:none; width:38px; height:38px; place-items:center; border-radius:11px; font-size:10px; font-weight:800; }
.dashboard-stat-icon.is-blue { background:var(--pl); color:var(--p); }
.dashboard-stat-icon.is-green { background:var(--okb); color:var(--ok); }
.dashboard-stat-icon.is-amber { background:var(--wab); color:var(--wa); }
.dashboard-stat-icon.is-violet { background:#f0ebff; color:#7048c8; }
:root[data-theme="dark"] .dashboard-stat-icon.is-violet { background:#30264c; color:#c0a8ff; }
.dashboard-stat-copy { display:grid; min-width:0; gap:3px; }
.dashboard-stat-copy>span { overflow:hidden; color:var(--mu); font-size:10px; text-overflow:ellipsis; white-space:nowrap; }
.dashboard-stat-copy strong { color:var(--tx); font-size:21px; line-height:1.2; }
.dashboard-stat-copy small { overflow:hidden; color:var(--mu); font-size:9px; text-overflow:ellipsis; white-space:nowrap; }
.dashboard-stat-arrow { margin-left:auto; color:var(--mu); font-size:15px; }
.dashboard-grid { display:grid; gap:14px; }
.dashboard-grid-two { grid-template-columns:repeat(2,minmax(0,1fr)); }
.dashboard-panel { min-width:0; padding:18px; }
.dashboard-panel-flush { padding:0; overflow:hidden; }
.dashboard-panel-heading { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px; }
.dashboard-panel-heading h2 { margin:0; color:var(--tx); font-size:14px; }
.dashboard-panel-heading>a { white-space:nowrap; }
.dashboard-panel-flush .dashboard-panel-heading { margin:0; padding:16px 18px; border-bottom:1px solid var(--bd); }
.dashboard-panel-intro { margin:-3px 0 13px; color:var(--mu); font-size:10px; }
.dashboard-count-pill { padding:5px 8px; border-radius:99px; background:var(--wab); color:var(--wa); font-size:9px; font-weight:750; white-space:nowrap; }
.building-occupancy { padding:12px 0; border-top:1px solid var(--bd); }
.building-occupancy:first-of-type { padding-top:0; border-top:0; }
.building-occupancy-heading,.building-occupancy-footer { display:flex; align-items:center; justify-content:space-between; gap:10px; }
.building-occupancy-heading>div { display:grid; gap:2px; }
.building-occupancy-heading strong { font-size:11px; }
.building-occupancy-heading span,.building-occupancy-footer { color:var(--mu); font-size:9px; }
.building-occupancy-heading>b { color:var(--p); font-size:12px; }
.dashboard-progress { display:block; height:7px; margin:8px 0 5px; overflow:hidden; border-radius:99px; background:var(--pl); }
.dashboard-progress>span { display:block; height:100%; border-radius:inherit; background:linear-gradient(90deg,var(--p),#60a5fa); }
.building-occupancy-footer span:last-child { color:var(--ok); font-weight:650; }
.incident-status-list { display:grid; gap:2px; }
.incident-status-row { display:flex; align-items:center; gap:9px; padding:8px 0; border-bottom:1px solid var(--bd); color:var(--mu); font-size:10px; }
.incident-status-row strong { margin-left:auto; color:var(--tx); font-size:12px; }
.incident-status-dot { width:8px; height:8px; border-radius:50%; background:var(--wa); }
.incident-status-dot.is-dang_xu_ly { background:var(--p2); }
.incident-status-dot.is-hoan_thanh { background:var(--ok); }
.dashboard-operational-summary { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:8px; margin-top:14px; }
.dashboard-operational-summary>div { display:grid; gap:5px; padding:10px; border-radius:9px; background:var(--bg); }
.dashboard-operational-summary span { color:var(--mu); font-size:9px; line-height:1.4; }
.dashboard-operational-summary strong { color:var(--tx); font-size:15px; }
.dashboard-table { min-width:640px; }
.dashboard-table th { font-size:9px; }
.dashboard-table td { font-size:10px; }
.dashboard-table td strong,.dashboard-table td small { display:block; }
.dashboard-table td strong { max-width:200px; overflow:hidden; color:var(--tx); font-size:10px; text-overflow:ellipsis; }
.dashboard-table td small { max-width:210px; margin-top:3px; overflow:hidden; color:var(--mu); font-size:9px; text-overflow:ellipsis; }
.dashboard-row-action { color:var(--p); font-size:9px; font-weight:750; text-decoration:none; white-space:nowrap; }
.dashboard-row-action:hover { text-decoration:underline; }
.recent-incident { display:flex; align-items:center; gap:10px; padding:12px 16px; border-bottom:1px solid var(--bd); }
.recent-incident:last-child { border-bottom:0; }
.recent-incident-icon { display:grid; flex:none; width:30px; height:30px; place-items:center; border-radius:9px; background:var(--wab); color:var(--wa); font-size:12px; font-weight:800; }
.recent-incident-icon.is-dang_xu_ly { background:var(--pl); color:var(--p); }
.recent-incident-icon.is-hoan_thanh { background:var(--okb); color:var(--ok); }
.recent-incident-copy { display:grid; min-width:0; flex:1; gap:3px; }
.recent-incident-copy strong,.recent-incident-copy span { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.recent-incident-copy strong { font-size:10px; }
.recent-incident-copy span,.recent-incident-meta small { color:var(--mu); font-size:9px; }
.recent-incident-meta { display:grid; justify-items:end; gap:4px; }
.incident-status-label { color:var(--wa); font-size:9px; font-weight:700; white-space:nowrap; }
.incident-status-label.is-dang_xu_ly { color:var(--p); }
.incident-status-label.is-hoan_thanh { color:var(--ok); }
.dashboard-empty { display:grid; justify-items:center; gap:5px; padding:28px 15px; color:var(--mu); text-align:center; }
.dashboard-empty>span { color:var(--p); font-size:21px; }
.dashboard-empty strong { color:var(--tx); font-size:11px; }
.dashboard-empty p { max-width:300px; font-size:9px; }
.dashboard-empty .btn { margin-top:7px; }
.dashboard-periods-panel { padding-bottom:8px; }
.dashboard-period { display:flex; align-items:center; gap:12px; padding:11px 0; border-top:1px solid var(--bd); color:var(--tx); text-decoration:none; }
.dashboard-period-calendar { display:grid; flex:none; width:42px; height:45px; align-content:center; justify-items:center; border:1px solid var(--bd); border-radius:9px; color:var(--p); font-size:16px; font-weight:800; line-height:1.1; }
.dashboard-period-calendar small { margin-top:3px; color:var(--mu); font-size:8px; font-weight:600; }
.dashboard-period-info { display:grid; min-width:0; flex:1; gap:3px; }
.dashboard-period-info strong,.dashboard-period-info>small { overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.dashboard-period-info strong { font-size:10px; }
.dashboard-period-info>small { color:var(--mu); font-size:9px; }
.dashboard-period-info .dashboard-progress { height:5px; margin:3px 0 0; }
.dashboard-period-count { display:grid; min-width:64px; justify-items:end; gap:2px; }
.dashboard-period-count strong { font-size:10px; }
.dashboard-period-count small { color:var(--mu); font-size:9px; }
.dashboard-period:hover .dashboard-period-info strong { color:var(--p); }
@media(max-width:1100px) { .dashboard-stats { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:900px) { .dashboard-grid-two { grid-template-columns:1fr; } }
@media(max-width:650px) { .dashboard-page { gap:13px; } .dashboard-header-actions { width:100%; justify-content:space-between; } .dashboard-hero { align-items:flex-start; padding:19px; } .dashboard-occupancy-ring { width:88px; } .dashboard-occupancy-value { width:68px; } .dashboard-occupancy-value strong { font-size:16px; } .dashboard-hero-actions { align-items:flex-start; flex-direction:column; gap:10px; } .dashboard-stat { min-height:82px; gap:8px; padding:10px; } .dashboard-stat-icon { width:32px; height:32px; } .dashboard-stat-copy strong { font-size:18px; } .dashboard-operational-summary { grid-template-columns:1fr; } .dashboard-period { gap:8px; } .dashboard-period-count { min-width:45px; } }
@media(max-width:430px) { .dashboard-hero { flex-direction:column; } .dashboard-occupancy { grid-template-columns:auto 1fr; align-items:center; justify-items:start; } .dashboard-occupancy-ring { width:58px; } .dashboard-occupancy-value { width:44px; } .dashboard-occupancy-value strong { font-size:11px; } .dashboard-occupancy-value span { font-size:7px; } .dashboard-occupancy>p { margin-left:4px; } .dashboard-stats { grid-template-columns:1fr 1fr; gap:7px; } .dashboard-stat { align-items:flex-start; min-height:92px; } .dashboard-stat-copy>span,.dashboard-stat-copy small { white-space:normal; } .dashboard-stat-arrow { position:absolute; top:10px; right:10px; } .dashboard-panel { padding:13px; } .dashboard-panel-flush { padding:0; } .dashboard-period-info>small { white-space:normal; } }
</style>
