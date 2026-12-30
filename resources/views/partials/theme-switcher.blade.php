<div id="mbk-theme-switcher"
     role="region"
     aria-label="Pilih tema warna"
     class="keep-light fixed bottom-3 left-3 sm:bottom-4 sm:left-4 z-40 inline-flex items-center gap-1 p-1 rounded-full bg-[#1C1917]/95 backdrop-blur-sm border border-[#44403C] shadow-lg shadow-black/25">
    <span class="hidden sm:inline-block text-[10px] font-medium text-[#A8A29E] pl-2 pr-1 select-none">Tema</span>
    <button type="button"
            data-set-theme="graphite"
            aria-pressed="false"
            title="Tema 1: Graphite & Safety Orange"
            class="mbk-theme-btn h-8 px-2.5 sm:px-3 rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5 text-[#D6D3D1] hover:text-white border border-transparent transition-colors">
        <span class="w-2.5 h-2.5 rounded-full border border-white/30 shrink-0" style="background: linear-gradient(135deg, #F4F4F2 50%, #1C1917 50%);" aria-hidden="true"></span>
        <span>Graphite</span>
    </button>
    <button type="button"
            data-set-theme="slate"
            aria-pressed="false"
            title="Tema 2: Brushed Slate & Safety Orange"
            class="mbk-theme-btn h-8 px-2.5 sm:px-3 rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5 text-[#D6D3D1] hover:text-white border border-transparent transition-colors">
        <span class="w-2.5 h-2.5 rounded-full border border-white/30 shrink-0" style="background: linear-gradient(135deg, #F4F6F8 50%, #0F172A 50%);" aria-hidden="true"></span>
        <span>Slate</span>
    </button>
    <button type="button"
            data-set-theme="dark"
            aria-pressed="false"
            title="Tema 3: Heavy Workshop Dark"
            class="mbk-theme-btn h-8 px-2.5 sm:px-3 rounded-full text-[11px] font-semibold inline-flex items-center gap-1.5 text-[#D6D3D1] hover:text-white border border-transparent transition-colors">
        <span class="w-2.5 h-2.5 rounded-full border border-white/30 shrink-0" style="background: linear-gradient(135deg, #1C1917 50%, #FE7F0C 50%);" aria-hidden="true"></span>
        <span>Dark</span>
    </button>
</div>

<script>
  (function () {
    const allowed = ['graphite', 'slate', 'dark'];
    const buttons = document.querySelectorAll('#mbk-theme-switcher .mbk-theme-btn');

    function syncThemeButtons(theme) {
      buttons.forEach((btn) => {
        const active = btn.getAttribute('data-set-theme') === theme;
        btn.setAttribute('aria-pressed', String(active));
        btn.style.backgroundColor = active ? '#FE7F0C' : 'transparent';
        btn.style.color = active ? '#111110' : '#D6D3D1';
        btn.style.borderColor = active ? '#FE7F0C' : 'transparent';
      });
    }

    function applyTheme(theme) {
      const next = allowed.includes(theme) ? theme : 'graphite';
      document.documentElement.setAttribute('data-theme', next);
      try { localStorage.setItem('mbk-theme', next); } catch (e) {}
      syncThemeButtons(next);
      window.dispatchEvent(new CustomEvent('mbk-theme-change', { detail: { theme: next } }));
    }

    const current = document.documentElement.getAttribute('data-theme') || 'graphite';
    syncThemeButtons(current);

    buttons.forEach((btn) => {
      btn.addEventListener('click', () => applyTheme(btn.getAttribute('data-set-theme')));
    });

    window.addEventListener('storage', (e) => {
      if (e.key === 'mbk-theme' && e.newValue) {
        applyTheme(e.newValue);
      }
    });
  })();
</script>

