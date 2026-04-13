<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? clean($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/main.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-brand d-flex align-items-center gap-3 px-3 py-3">

      <!-- Icon -->
      <div class="brand-icon d-flex align-items-center justify-content-center">
        <i class="fas fa-chart-line"></i>
      </div>

      <!-- Text -->
      <div class="brand-text">
        <div class="brand-sub">Management System</div>
      </div>

    </div>

    <style>
      .sidebar-brand {
        border-bottom: 1px solid #eee;
      }

      .brand-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #4e73df, #224abe);
        color: #fff;
        font-size: 18px;
        border-radius: 12px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      .brand-sub {
        font-size: 13px;
        font-weight: 500;
        color: #555;
      }
    </style>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Menu</div>
      <a href="<?= BASE_URL ?>/index.php" class="nav-item <?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="7" height="7" />
          <rect x="14" y="3" width="7" height="7" />
          <rect x="3" y="14" width="7" height="7" />
          <rect x="14" y="14" width="7" height="7" />
        </svg>
        Dashboard
      </a>
      <a href="<?= BASE_URL ?>/pages/form.php" class="nav-item <?= ($activePage ?? '') === 'form' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
          <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
        </svg>
        Input Laporan
      </a>
      <a href="<?= BASE_URL ?>/pages/riwayat.php"
        class="nav-item <?= ($activePage ?? '') === 'riwayat' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <polyline points="12 6 12 12 16 14" />
        </svg>
        Riwayat Laporan
      </a>
      <a href="<?= BASE_URL ?>/pages/kinerja.php"
        class="nav-item <?= ($activePage ?? '') === 'kinerja' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 12h18" />
          <path d="M12 3v18" />
          <path d="M16 7l-4 4-4-4" />
          <path d="M16 17l-4-4-4 4" />
        </svg>
        Kinerja Karyawan
      </a>

      <div class="nav-section-label" style="margin-top: 16px;">Laporan</div>
      <a href="<?= BASE_URL ?>/pages/laporan-hari.php"
        class="nav-item <?= ($activePage ?? '') === 'laporan-hari' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
          <polyline points="14 2 14 8 20 8" />
          <line x1="12" y1="11" x2="12" y2="17" />
          <line x1="9" y1="14" x2="15" y2="14" />
        </svg>
        Laporan Harian
      </a>
      <a href="<?= BASE_URL ?>/pages/laporan-omset.php"
        class="nav-item <?= ($activePage ?? '') === 'laporan-omset' ? 'active' : '' ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="1" x2="12" y2="23" />
          <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
        </svg>
        Omset Harian
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sf-version">v<?= APP_VERSION ?></div>
    </div>
  </aside>

  <!-- OVERLAY (mobile) -->
  <div class="overlay" id="overlay" onclick="closeSidebar()"></div>

  <!-- MAIN WRAPPER -->
  <div class="main-wrapper">

    <!-- TOPBAR -->
    <header class="topbar">
      <button class="menu-toggle" onclick="toggleSidebar()" aria-label="Toggle menu">
        <span></span><span></span><span></span>
      </button>
      <div class="topbar-title"><?= isset($pageTitle) ? clean($pageTitle) : APP_NAME ?></div>
      <div class="topbar-right">
        <span class="topbar-date"><?= date('d M Y') ?></span>
        <div class="topbar-user">
          <button class="user-btn" onclick="toggleUserMenu()" aria-label="User menu">
            <span class="user-avatar">
              <?= strtoupper(substr(Auth::getUser()['nama'] ?? 'U', 0, 1)) ?>
            </span>
            <span class="user-name"><?= clean(Auth::getUser()['nama'] ?? 'User') ?></span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </button>
          <div class="user-menu" id="userMenu">
            <a href="<?= BASE_URL ?>/pages/logout.php" class="user-menu-item logout-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                <polyline points="16 17 21 12 16 7" />
                <line x1="21" y1="12" x2="9" y2="12" />
              </svg>
              Logout
            </a>
          </div>
        </div>
      </div>
    </header>

    <style>
      .topbar-user {
        position: relative;
        margin-left: 20px;
      }

      .user-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        background: none;
        border: none;
        cursor: pointer;
        padding: 8px 12px;
        border-radius: 8px;
        transition: all 0.3s;
        font-size: 14px;
        color: #555;
        font-weight: 500;
      }

      .user-btn:hover {
        background-color: #f5f5f5;
      }

      .user-avatar {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
      }

      .user-btn svg {
        width: 16px;
        height: 16px;
        transition: transform 0.3s;
      }

      .user-btn.active svg {
        transform: rotate(180deg);
      }

      .user-name {
        display: none;
      }

      @media (min-width: 768px) {
        .user-name {
          display: inline;
        }
      }

      .user-menu {
        position: absolute;
        top: 100%;
        right: 0;
        background: white;
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        min-width: 180px;
        margin-top: 8px;
        display: none;
        z-index: 1000;
        animation: dropIn 0.2s ease-out;
      }

      @keyframes dropIn {
        from {
          opacity: 0;
          transform: translateY(-10px);
        }

        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      .user-menu.show {
        display: block;
      }

      .user-menu-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        color: #333;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
        font-size: 14px;
      }

      .user-menu-item:hover {
        background-color: #f5f5f5;
        color: #667eea;
      }

      .user-menu-item svg {
        width: 18px;
        height: 18px;
      }

      .user-menu-item.logout-btn:hover {
        background-color: #fee;
        color: #c33;
      }
    </style>

    <script>
      function toggleUserMenu() {
        const userMenu = document.getElementById('userMenu');
        const userBtn = document.querySelector('.user-btn');
        userMenu.classList.toggle('show');
        userBtn.classList.toggle('active');
      }

      // Close menu when clicking outside
      document.addEventListener('click', function(event) {
        const userMenu = document.getElementById('userMenu');
        const userBtn = document.querySelector('.user-btn');
        if (!event.target.closest('.topbar-user')) {
          userMenu.classList.remove('show');
          userBtn.classList.remove('active');
        }
      });
    </script>

    <!-- FLASH MESSAGE -->
    <?php $flash = getFlash();
    if ($flash): ?>
      <div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <?php if ($flash['type'] === 'success'): ?>
            <path d="M22 11.08V12a10 10 0 11-5.93-9.14" />
            <polyline points="22 4 12 14.01 9 11.01" />
          <?php else: ?>
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          <?php endif; ?>
        </svg>
        <span><?= clean($flash['msg']) ?></span>
        <button onclick="this.parentElement.remove()" class="flash-close">&times;</button>
      </div>
    <?php endif; ?>

    <!-- PAGE CONTENT -->
    <main class="page-content">