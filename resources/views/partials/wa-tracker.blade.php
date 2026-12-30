<script>
  (function () {
    document.addEventListener('click', function (e) {
      const link = e.target.closest('a[href*="wa.me"]');
      if (!link) return;

      let label = link.getAttribute('data-track-label') || '';
      if (!label) {
        try {
          const u = new URL(link.href);
          const text = u.searchParams.get('text') || '';
          const matchProduk = text.match(/produk\s+([^.(]+)/i);
          const matchServis = text.match(/untuk\s+([^.(]+)/i);
          if (matchProduk && matchProduk[1]) {
            label = matchProduk[1].trim();
          } else if (matchServis && matchServis[1]) {
            label = matchServis[1].trim();
          }
        } catch (err) {}
      }
      if (!label) {
        const modal = link.closest('#detail-modal');
        if (modal) {
          const title = modal.querySelector('#modal-title');
          if (title && title.textContent.trim()) label = title.textContent.trim();
        }
      }
      if (!label) {
        const card = link.closest('article');
        if (card) {
          const heading = card.querySelector('h2, h3');
          if (heading && heading.textContent.trim()) label = heading.textContent.trim();
        }
      }
      if (!label) {
        label = (link.textContent || '').replace(/\s+/g, ' ').trim() || 'WhatsApp Umum';
      }

      const payload = JSON.stringify({
        event_type: 'wa_click',
        page_path: window.location.pathname || '/',
        label: label.slice(0, 160)
      });

      if (navigator.sendBeacon) {
        const blob = new Blob([payload], { type: 'application/json' });
        navigator.sendBeacon('/track', blob);
      } else {
        fetch('/track', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: payload,
          keepalive: true
        }).catch(function () {});
      }
    }, true);
  })();
</script>

