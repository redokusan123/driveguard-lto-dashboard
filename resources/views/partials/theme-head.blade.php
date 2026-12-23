<script>
    (function () {
        if (localStorage.getItem('driveguard_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    })();
</script>
<style>
    /* Global Dark Mode Overrides (TailAdmin / DriveGuard Aligned) */
    html.dark body { background-color: #0F172A !important; color: #E2E8F0 !important; }
    html.dark aside,
    html.dark header,
    html.dark .bg-white { background-color: #1E293B !important; }
    html.dark .bg-\[\#F9FAFB\],
    html.dark .bg-slate-50 { background-color: #0F172A !important; }
    html.dark .bg-slate-100 { background-color: #334155 !important; }
    html.dark .border-slate-200,
    html.dark .border-slate-100,
    html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: #334155 !important; }
    html.dark .text-slate-900,
    html.dark .text-slate-800 { color: #F8FAFC !important; }
    html.dark .text-slate-700,
    html.dark .text-slate-600 { color: #CBD5E1 !important; }
    html.dark .text-slate-500,
    html.dark .text-slate-400 { color: #94A3B8 !important; }
    html.dark input:not([type="checkbox"]),
    html.dark select {
        background-color: #0F172A !important;
        color: #F8FAFC !important;
        border-color: #334155 !important;
    }
    html.dark tbody tr:hover { background-color: rgba(51, 65, 85, 0.45) !important; }
    html.dark .hover\:bg-slate-50:hover,
    html.dark .hover\:bg-slate-100:hover { background-color: #334155 !important; }
    html.dark .bg-\[\#ECF3FF\] { background-color: rgba(70, 95, 255, 0.18) !important; }

    /* Sleek Dark Mode for Heatmap Badges & Spot Buttons */
    html.dark .heatmap-risk-pill {
        background-color: rgba(239, 68, 68, 0.15) !important;
        color: #FCA5A5 !important;
        border-color: rgba(239, 68, 68, 0.35) !important;
    }
    html.dark .heatmap-points-btn {
        background-color: rgba(239, 68, 68, 0.14) !important;
        color: #FECACA !important;
        border-color: rgba(239, 68, 68, 0.35) !important;
    }
    html.dark .heatmap-points-btn:hover {
        background-color: rgba(239, 68, 68, 0.24) !important;
    }
    html.dark .hotspot-jump-btn {
        background-color: #0F172A !important;
        color: #E2E8F0 !important;
        border-color: #334155 !important;
    }
    html.dark .hotspot-jump-btn:hover {
        background-color: rgba(70, 95, 255, 0.14) !important;
        border-color: rgba(70, 95, 255, 0.5) !important;
    }
    html.dark .hotspot-jump-btn.is-active {
        background-color: rgba(70, 95, 255, 0.2) !important;
        border-color: #465FFF !important;
        box-shadow: 0 0 0 1px rgba(70, 95, 255, 0.35);
    }

    /* Dark-tinted Leaflet Map Tiles */
    html.dark .leaflet-tile-pane { filter: invert(100%) hue-rotate(180deg) brightness(95%) contrast(90%); }
</style>