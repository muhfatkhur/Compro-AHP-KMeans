<script>
  (function () {
    try {
      var allowed = { graphite: true, slate: true, dark: true };
      var saved = localStorage.getItem('mbk-theme');
      document.documentElement.setAttribute('data-theme', allowed[saved] ? saved : 'graphite');
    } catch (e) {
      document.documentElement.setAttribute('data-theme', 'graphite');
    }
  })();
</script>
<style id="mbk-theme-vars">
  :root,
  [data-theme="graphite"] {
    color-scheme: light;
    --t-paper: #F4F4F2;
    --t-surface: #FFFFFF;
    --t-surface-alt: #FAFAF9;
    --t-line: #E2E0DC;
    --t-line-strong: #D6D3D1;
    --t-graphite: #1C1917;
    --t-graphite-soft: #292524;
    --t-graphite-deep: #141413;
    --t-graphite-line: #44403C;
    --t-ink: #111110;
    --t-muted: #57534E;
    --t-brand: #FE7F0C;
    --t-brand-hover: #EA6D00;
    --t-brand-ink: #C2410C;
    --t-brand-tint: #FFF4E8;
    --t-brand-border: #FED7AA;
    --t-chart-views: #1C1917;
    --t-chart-grid: #E2E0DC;
    --t-chart-tick: #57534E;
    --t-header-bg: rgba(250, 250, 249, 0.95);
    --t-scroll-thumb: #D6D3D1;
  }

  [data-theme="slate"] {
    color-scheme: light;
    --t-paper: #F4F6F8;
    --t-surface: #FFFFFF;
    --t-surface-alt: #F8FAFC;
    --t-line: #CBD5E1;
    --t-line-strong: #94A3B8;
    --t-graphite: #0F172A;
    --t-graphite-soft: #1E293B;
    --t-graphite-deep: #0B1120;
    --t-graphite-line: #334155;
    --t-ink: #0F172A;
    --t-muted: #334155;
    --t-brand: #FE7F0C;
    --t-brand-hover: #E06800;
    --t-brand-ink: #C2410C;
    --t-brand-tint: #FFF4E8;
    --t-brand-border: #FED7AA;
    --t-chart-views: #0F172A;
    --t-chart-grid: #CBD5E1;
    --t-chart-tick: #334155;
    --t-header-bg: rgba(248, 250, 252, 0.95);
    --t-scroll-thumb: #94A3B8;
  }

  [data-theme="dark"] {
    color-scheme: dark;
    --t-paper: #1C1917;
    --t-surface: #292524;
    --t-surface-alt: #23201E;
    --t-line: #44403C;
    --t-line-strong: #57534E;
    --t-graphite: #141413;
    --t-graphite-soft: #292524;
    --t-graphite-deep: #0F0E0D;
    --t-graphite-line: #44403C;
    --t-ink: #FAFAF9;
    --t-muted: #D6D3D1;
    --t-brand: #FE7F0C;
    --t-brand-hover: #EA6D00;
    --t-brand-ink: #FE7F0C;
    --t-brand-tint: rgba(254, 127, 12, 0.14);
    --t-brand-border: rgba(254, 127, 12, 0.38);
    --t-chart-views: #FAFAF9;
    --t-chart-grid: #44403C;
    --t-chart-tick: #A8A29E;
    --t-header-bg: rgba(20, 20, 19, 0.95);
    --t-scroll-thumb: #57534E;
  }

  /* Keep surfaces & badges legible when Theme 3 (Dark) is active */
  [data-theme="dark"] body {
    background-color: var(--t-paper);
    color: var(--t-muted);
  }
  [data-theme="dark"] header.sticky {
    background-color: var(--t-header-bg) !important;
    border-color: var(--t-line) !important;
  }
  [data-theme="dark"] .bg-\[\#FAFAF9\]:not(.keep-light),
  [data-theme="dark"] .bg-\[\#FAFAF9\]\/95:not(.keep-light) {
    background-color: var(--t-surface-alt) !important;
  }
  [data-theme="dark"] .bg-white:not(.keep-light) {
    background-color: var(--t-surface) !important;
  }
  [data-theme="dark"] .hover\:bg-\[\#FAFAF9\]:hover {
    background-color: #322E2B !important;
  }
  [data-theme="dark"] .border-\[\#FED7AA\] {
    border-color: var(--t-brand-border) !important;
  }
  [data-theme="dark"] .bg-brand,
  [data-theme="dark"] .bg-noodle {
    color: #111110 !important;
  }
  [data-theme="dark"] .bg-brand .text-ink,
  [data-theme="dark"] .bg-noodle .text-ink {
    color: #111110 !important;
  }
  [data-theme="dark"] .text-ink.bg-brand,
  [data-theme="dark"] .text-ink.bg-noodle,
  [data-theme="dark"] a.bg-brand,
  [data-theme="dark"] button.bg-brand,
  [data-theme="dark"] a.bg-noodle,
  [data-theme="dark"] button.bg-noodle {
    color: #111110 !important;
  }
  [data-theme="dark"] .bg-noodle .text-ink\/85 {
    color: rgba(17, 17, 16, 0.85) !important;
  }
  [data-theme="dark"] .bg-noodle a.bg-gunmetal,
  [data-theme="dark"] .bg-noodle a.bg-ink {
    background-color: #141413 !important;
    color: #FAFAF9 !important;
  }
  [data-theme="dark"] .bg-noodle .border-ink\/30 {
    border-color: rgba(17, 17, 16, 0.35) !important;
  }
  [data-theme="dark"] .bg-emerald-50 {
    background-color: rgba(16, 185, 129, 0.14) !important;
  }
  [data-theme="dark"] .border-emerald-200 {
    border-color: rgba(16, 185, 129, 0.35) !important;
  }
  [data-theme="dark"] .text-emerald-800,
  [data-theme="dark"] .text-emerald-700 {
    color: #6EE7B7 !important;
  }
  [data-theme="dark"] .bg-red-50 {
    background-color: rgba(239, 68, 68, 0.14) !important;
  }
  [data-theme="dark"] .border-red-200 {
    border-color: rgba(239, 68, 68, 0.35) !important;
  }
  [data-theme="dark"] .text-red-800,
  [data-theme="dark"] .text-red-700 {
    color: #FCA5A5 !important;
  }
  [data-theme="dark"] .bg-blue-50 {
    background-color: rgba(59, 130, 246, 0.14) !important;
  }
  [data-theme="dark"] .border-blue-200 {
    border-color: rgba(59, 130, 246, 0.35) !important;
  }
  [data-theme="dark"] .text-blue-800 {
    color: #93C5FD !important;
  }
  [data-theme="dark"] .hover\:bg-\[\#FFEDD5\]:hover {
    background-color: rgba(254, 127, 12, 0.24) !important;
  }
  [data-theme="dark"] .hover\:bg-emerald-100:hover {
    background-color: rgba(16, 185, 129, 0.24) !important;
  }
  [data-theme="dark"] .hover\:bg-red-100:hover {
    background-color: rgba(239, 68, 68, 0.24) !important;
  }
  [data-theme="dark"] .hover\:bg-red-50:hover {
    background-color: rgba(239, 68, 68, 0.18) !important;
  }
  [data-theme="dark"] input:not([type="file"]):not([type="checkbox"]):not([type="radio"]),
  [data-theme="dark"] select,
  [data-theme="dark"] textarea {
    background-color: #1C1917 !important;
    color: #FAFAF9 !important;
    border-color: #44403C !important;
  }
  [data-theme="dark"] input[type="file"]::file-selector-button {
    background-color: #1C1917;
    border-color: #44403C;
    color: #FAFAF9;
  }
  [data-theme="dark"] #site-header .logo-frame {
    background-color: #FAFAF9;
    padding: 4px 10px;
    border-radius: 6px;
  }
  [data-theme="dark"] #mobile-menu {
    background-color: #141413 !important;
    border-color: #44403C !important;
  }
  [data-theme="dark"] #nav-underline,
  [data-theme="dark"] #filter-underline {
    background-color: #FE7F0C !important;
  }
  [data-theme="dark"] .nav-link.is-active,
  [data-theme="dark"] .nav-link:hover,
  [data-theme="dark"] .filter-tab.is-active,
  [data-theme="dark"] .filter-tab:hover {
    color: #FAFAF9 !important;
  }
  [data-theme="dark"] .service-acc[data-open="true"] .service-plus {
    background-color: #FE7F0C !important;
    border-color: #FE7F0C !important;
    color: #111110 !important;
  }
  [data-theme="dark"] ::-webkit-scrollbar-thumb {
    background: var(--t-scroll-thumb);
  }
  [data-theme="dark"] a.bg-ink,
  [data-theme="dark"] button.bg-ink {
    background-color: #FE7F0C !important;
    color: #111110 !important;
  }
  [data-theme="dark"] .border-line.text-ink:hover {
    border-color: #FE7F0C !important;
  }
  [data-theme="dark"] footer {
    background-color: #0F0E0D !important;
    border-top: 1px solid #292524;
  }
  [data-theme="dark"] .text-\[\#15803D\] {
    color: #4ADE80 !important;
  }
  [data-theme="dark"] .bg-\[\#DCFCE7\] {
    background-color: rgba(34, 197, 94, 0.16) !important;
  }
  [data-theme="dark"] .text-\[\#166534\] {
    color: #86EFAC !important;
  }
  [data-theme="dark"] .border-\[\#86EFAC\] {
    border-color: rgba(134, 239, 172, 0.35) !important;
  }
  [data-theme="dark"] .text-graphite {
    color: #E7E5E4 !important;
  }
</style>

