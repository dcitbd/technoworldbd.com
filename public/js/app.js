(function () {
  const modal = document.getElementById('searchModal');
  const openBtn = document.getElementById('openSearchBtn');
  const closeBtn = document.getElementById('closeSearchBtn');
  const input = document.getElementById('popupSearchInput');
  const preview = document.getElementById('searchPreviewList');
  const baseUrl = window.TWBD_BASE_URL || '';

  if (openBtn && modal) {
    openBtn.addEventListener('click', () => {
      modal.classList.add('open');
      setTimeout(() => input && input.focus(), 60);
    });
  }
  if (closeBtn && modal) {
    closeBtn.addEventListener('click', () => modal.classList.remove('open'));
  }
  if (modal) {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) modal.classList.remove('open');
    });
  }

  let timer = null;
  if (input && preview) {
    input.addEventListener('input', () => {
      clearTimeout(timer);
      const q = input.value.trim();
      if (q.length < 1) {
        preview.innerHTML = '';
        return;
      }
      timer = setTimeout(async () => {
        try {
          const res = await fetch(`${baseUrl}/api/search?q=${encodeURIComponent(q)}`);
          const data = await res.json();
          if (!data.items || !data.items.length) {
            preview.innerHTML = '<div style="font-size:13px;color:#64748b;padding:8px;">কোনো প্রোডাক্ট পাওয়া যায়নি।</div>';
            return;
          }
          preview.innerHTML = data.items.slice(0, 5).map(item => `
            <a href="${item.url}" class="preview-item">
              <img src="${item.image}" alt="${item.name}">
              <div style="flex:1;min-width:0;">
                <div style="font-weight:600;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${item.name}</div>
                <div style="font-size:12px;color:#64748b;">${item.brand || ''}</div>
              </div>
              <div style="font-weight:700;color:#0284c7;">${item.price_formatted}</div>
            </a>
          `).join('');
        } catch (err) {
          preview.innerHTML = '';
        }
      }, 220);
    });
  }

  // AJAX Add to Cart
  document.querySelectorAll('form.ajax-cart-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      fd.append('ajax', '1');
      try {
        const res = await fetch(form.action, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.ok) {
          const badge = document.getElementById('cartBadge');
          if (badge) badge.textContent = data.cart_count;
          const btn = form.querySelector('button[type="submit"]');
          if (btn) {
            const old = btn.textContent;
            btn.textContent = 'যুক্ত হয়েছে ✓';
            setTimeout(() => btn.textContent = old, 1400);
          }
        }
      } catch (err) {
        form.submit();
      }
    });
  });

  // AJAX Toggle Favorite
  document.querySelectorAll('form.ajax-fav-form').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(form);
      fd.append('ajax', '1');
      try {
        const res = await fetch(form.action, { method: 'POST', body: fd });
        const data = await res.json();
        if (data.ok) {
          const badge = document.getElementById('favBadge');
          if (badge) badge.textContent = data.fav_count;
        }
      } catch (err) {
        form.submit();
      }
    });
  });

  // Register Service Worker for PWA Apps
  if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(`${baseUrl}/public/sw.js`).catch(() => {});
  }

  // PWA Install Prompt
  let deferredPrompt = null;
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    deferredPrompt = e;
    document.querySelectorAll('.pwa-install-btn').forEach(btn => btn.style.display = 'inline-flex');
  });
  document.querySelectorAll('.pwa-install-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
      if (deferredPrompt) {
        deferredPrompt.prompt();
        await deferredPrompt.userChoice;
        deferredPrompt = null;
      } else {
        window.location.href = `${baseUrl}/apps`;
      }
    });
  });
})();
