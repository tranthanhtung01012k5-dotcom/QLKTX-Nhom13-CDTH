<style>
.reports-page { display: grid; gap: 18px; }
.reports-header { margin-bottom: 0; align-items: center; gap: 12px; }
.reports-meta { margin: 4px 0 0; color: var(--mu); font-size: 13px; }
.reports-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

.reports-filter-card { padding: 12px 16px; }
.reports-filter-form { display: flex; flex-wrap: wrap; align-items: flex-end; gap: 12px; }
.reports-filter-field { display: grid; gap: 5px; min-width: 170px; font-size: 11.5px; font-weight: 600; color: var(--mu); }
.reports-filter-field select,
.reports-filter-field input { height: 38px; padding: 0 11px; border: 1px solid var(--bd); border-radius: 9px; background: var(--c); color: var(--tx); font: inherit; font-size: 13px; }
.reports-filter-field[hidden] { display: none !important; }
.reports-filter-actions { display: flex; gap: 8px; margin-left: auto; }

.reports-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
.reports-kpi {
    display: grid;
    gap: 10px;
    padding: 18px;
    border: 1px solid var(--bd);
    border-radius: 14px;
    background: var(--c);
    text-decoration: none;
    color: inherit;
    transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease;
}
.reports-kpi:hover {
    transform: translateY(-2px);
    border-color: color-mix(in srgb, var(--p2) 38%, var(--bd));
    box-shadow: 0 10px 24px rgba(15, 31, 61, .07);
}
.reports-kpi-top { display: flex; align-items: center; justify-content: space-between; gap: 8px; }
.reports-kpi-top span { font-size: 12.5px; font-weight: 600; color: var(--mu); }
.reports-kpi-icon { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 9px; font-size: 14px; font-weight: 700; }
.reports-kpi-icon.is-blue { background: var(--pl); color: var(--p); }
.reports-kpi-icon.is-green { background: var(--okb); color: var(--ok); }
.reports-kpi-icon.is-amber { background: var(--wab); color: var(--wa); }
.reports-kpi-icon.is-red { background: var(--erb); color: var(--er); }
.reports-kpi strong { font-size: clamp(20px, 1.9vw, 25px); letter-spacing: -.02em; color: var(--tx); line-height: 1.15; }
.reports-kpi small { font-size: 12px; color: var(--mu); }
.reports-kpi-bar { height: 5px; border-radius: 999px; background: var(--pl); overflow: hidden; }
.reports-kpi-bar > span { display: block; height: 100%; border-radius: inherit; }

.reports-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
.reports-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
.reports-panel { padding: 20px; min-width: 0; }
.reports-panel-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
.reports-panel-head h2 { margin: 0; font-size: 15px; color: var(--tx); }
.reports-panel-head p { margin: 3px 0 0; font-size: 12px; color: var(--mu); }
.reports-pill { display: inline-flex; align-items: center; padding: 4px 10px; border-radius: 999px; background: var(--pl); color: var(--p); font-size: 11px; font-weight: 700; white-space: nowrap; text-decoration: none; }
.reports-pill.is-ok { background: var(--okb); color: var(--ok); }
.reports-pill.is-wa { background: var(--wab); color: var(--wa); }

.reports-chart-legend { display: flex; flex-wrap: wrap; gap: 16px; margin-bottom: 10px; font-size: 12px; color: var(--mu); }
.reports-legend-item { display: inline-flex; align-items: center; gap: 6px; }
.reports-legend-dot { width: 9px; height: 9px; border-radius: 3px; }
.reports-bars-wrap {
    position: relative;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(48px, 1fr));
    gap: 10px;
    align-items: end;
    height: 205px;
    padding: 18px 8px 6px;
    border-bottom: 1px solid var(--bd);
    background-image: linear-gradient(to top, color-mix(in srgb, var(--bd) 45%, transparent) 1px, transparent 1px);
    background-size: 100% 25%;
}
.reports-bar-col { position: relative; display: grid; justify-items: center; gap: 7px; height: 100%; align-content: end; }
.reports-bar-pair { display: flex; align-items: flex-end; justify-content: center; gap: 5px; width: 100%; height: 150px; }
.reports-bar { width: 16px; min-height: 4px; border-radius: 5px 5px 2px 2px; transition: transform .15s ease, filter .15s ease; }
.reports-bar.is-collected { background: linear-gradient(180deg, #22c55e, #16a34a); }
.reports-bar.is-unpaid { background: linear-gradient(180deg, #fbbf24, #d97706); }
.reports-bar-col:hover .reports-bar { transform: translateY(-2px); filter: brightness(1.06); }
.reports-bar-label { font-size: 11.5px; font-weight: 600; color: var(--mu); }
.reports-bar-tooltip {
    position: absolute;
    bottom: calc(100% - 8px);
    left: 50%;
    transform: translateX(-50%);
    z-index: 6;
    min-width: 155px;
    padding: 8px 10px;
    border-radius: 8px;
    background: #0f172a;
    color: #f8fafc;
    font-size: 11.5px;
    line-height: 1.45;
    box-shadow: 0 10px 24px rgba(0, 0, 0, .25);
    opacity: 0;
    pointer-events: none;
    transition: opacity .14s ease;
    white-space: nowrap;
}
.reports-bar-col:hover .reports-bar-tooltip { opacity: 1; }

.reports-donut-layout { display: grid; grid-template-columns: 150px minmax(0, 1fr); gap: 20px; align-items: center; }
.reports-donut-box { position: relative; width: 146px; height: 146px; margin: 0 auto; }
.reports-donut-svg { width: 100%; height: 100%; transform: rotate(-90deg); }
.reports-donut-center { position: absolute; inset: 0; display: grid; align-content: center; justify-items: center; text-align: center; pointer-events: none; }
.reports-donut-center strong { font-size: 21px; color: var(--tx); line-height: 1.1; }
.reports-donut-center span { font-size: 11px; color: var(--mu); margin-top: 2px; }

.reports-breakdown-list { display: grid; gap: 11px; }
.reports-breakdown-item { display: grid; gap: 5px; }
.reports-breakdown-row { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12.5px; }
.reports-breakdown-name { display: inline-flex; align-items: center; gap: 7px; color: var(--tx); font-weight: 600; min-width: 0; }
.reports-breakdown-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
.reports-breakdown-val { color: var(--mu); font-size: 12px; white-space: nowrap; }
.reports-breakdown-val strong { color: var(--tx); }
.reports-progress { height: 7px; border-radius: 999px; background: var(--pl); overflow: hidden; }
.reports-progress > span { display: block; height: 100%; border-radius: inherit; }

.reports-table-panel { padding: 0; overflow: hidden; }
.reports-table-panel .reports-panel-head { margin: 0; padding: 16px 20px; border-bottom: 1px solid var(--bd); }
.reports-empty { padding: 28px 16px; text-align: center; color: var(--mu); font-size: 13px; }

@media (max-width: 1120px) {
    .reports-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .reports-grid-3 { grid-template-columns: 1fr; }
}
@media (max-width: 900px) {
    .reports-grid-2 { grid-template-columns: 1fr; }
}
@media (max-width: 580px) {
    .reports-donut-layout { grid-template-columns: 1fr; }
    .reports-kpis { grid-template-columns: 1fr; }
    .reports-filter-actions { margin-left: 0; width: 100%; }
}
@media print {
    header.hd, aside#manager-sidebar, .reports-actions, .reports-filter-card { display: none !important; }
    body, main { background: #fff !important; margin: 0 !important; padding: 0 !important; }
    .card, .reports-kpi { box-shadow: none !important; break-inside: avoid; }
}
</style>
