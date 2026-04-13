/**
 * Laporan Harian — Main JS
 */

// ============================================================
// SIDEBAR TOGGLE
// ============================================================
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('open');
  document.getElementById('overlay').classList.toggle('show');
}
function closeSidebar() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('show');
}

// ============================================================
// TABS
// ============================================================
function switchTab(tabId, btn) {
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById(tabId).classList.add('active');
  btn.classList.add('active');
}

// ============================================================
// RUPIAH FORMAT INPUT
// ============================================================
document.addEventListener('DOMContentLoaded', function () {
  // Format rupiah on input
  document.querySelectorAll('input.rupiah-input').forEach(function (el) {
    el.addEventListener('input', function () {
      let raw = this.value.replace(/[^\d]/g, '');
      this.value = raw ? parseInt(raw, 10).toLocaleString('id-ID') : '';
    });
    // On form submit, strip formatting
    const form = el.closest('form');
    if (form) {
      form.addEventListener('submit', function () {
        el.value = el.value.replace(/\./g, '').replace(',', '.');
      }, { once: true });
    }
  });

  // Auto-dismiss flash after 5s
  const flash = document.getElementById('flashMsg');
  if (flash) setTimeout(() => flash.remove(), 5000);

  // Add staff block counter badge
  updateStaffCounters();
});

function updateStaffCounters() {
  document.querySelectorAll('.staff-block').forEach(function (block) {
    const inputs = block.querySelectorAll('input[type="text"], input[type="number"]');
    let filled = 0;
    inputs.forEach(i => { if (i.value.trim() !== '') filled++; });
    const title = block.querySelector('.staff-block-title');
    if (title) {
      const existing = title.querySelector('.fill-badge');
      if (existing) existing.remove();
      if (filled > 0) {
        const badge = document.createElement('span');
        badge.className = 'fill-badge badge badge-green';
        badge.style.marginLeft = 'auto';
        badge.textContent = filled + ' diisi';
        title.appendChild(badge);
      }
    }
  });
}

// ============================================================
// COPY WHATSAPP TEXT
// ============================================================
function copyWAText() {
  const el = document.getElementById('waPreview');
  if (!el) return;
  navigator.clipboard.writeText(el.textContent).then(function () {
    showToast('Teks berhasil disalin ke clipboard!', 'success');
  }).catch(function () {
    // Fallback
    const ta = document.createElement('textarea');
    ta.value = el.textContent;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    showToast('Teks berhasil disalin!', 'success');
  });
}

// ============================================================
// TOAST NOTIFICATION
// ============================================================
function showToast(msg, type = 'success') {
  const colors = { success: '#34c77b', error: '#e05c5c', info: '#4f8ef7' };
  const toast = document.createElement('div');
  toast.style.cssText = `
    position:fixed; bottom:24px; right:24px; z-index:9999;
    background:${colors[type] || colors.success}; color:#fff;
    padding:12px 22px; border-radius:10px; font-size:14px;
    font-weight:600; box-shadow:0 4px 20px rgba(0,0,0,0.3);
    transform:translateY(20px); opacity:0;
    transition:all 0.3s ease; max-width:320px;
  `;
  toast.textContent = msg;
  document.body.appendChild(toast);
  requestAnimationFrame(() => {
    toast.style.transform = 'translateY(0)';
    toast.style.opacity = '1';
  });
  setTimeout(() => {
    toast.style.transform = 'translateY(20px)';
    toast.style.opacity = '0';
    setTimeout(() => toast.remove(), 300);
  }, 3500);
}

// ============================================================
// CONFIRM DELETE
// ============================================================
function confirmDelete(url, name) {
  if (confirm(`Hapus laporan tanggal "${name}"?\n\nData yang terhapus tidak dapat dikembalikan.`)) {
    window.location.href = url;
  }
}

// ============================================================
// FORM SUBMIT LOADING
// ============================================================
document.addEventListener('submit', function (e) {
  const btn = e.target.querySelector('button[type="submit"]');
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16" style="animation:spin 1s linear infinite"><line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/><line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/><line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/><line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/></svg> Menyimpan...';
  }
});

// Spin animation
const style = document.createElement('style');
style.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
document.head.appendChild(style);
