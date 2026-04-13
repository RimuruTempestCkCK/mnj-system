<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Require login
Auth::requireLogin();

$db = Database::getInstance();

// Get filters from GET
$filterTanggal = $_GET['tanggal'] ?? '';
$filterPerusahaan = $_GET['perusahaan'] ?? '';

// Build WHERE clause
$where = "1=1";
if ($filterTanggal) {
  $ft = $db->escape($filterTanggal);
  $where .= " AND lh.tanggal = '$ft'";
}
if ($filterPerusahaan) {
  $fp = $db->escape($filterPerusahaan);
  $where .= " AND lp.perusahaan = '$fp'";
}

// Query omset (revenue) per hari
$sql = "SELECT 
        lh.id,
        lh.tanggal,
        lh.hari,
        lp.perusahaan,
        COALESCE(SUM(lp.revenue), 0) AS total_revenue,
        COALESCE(SUM(lp.nett_profit), 0) AS total_nett,
        COALESCE(SUM(lp.buku_cetak), 0) AS total_buku,
        COUNT(lp.id) AS jumlah_item
    FROM laporan_harian lh
    LEFT JOIN laporan_penjualan lp ON lh.id = lp.laporan_id
    WHERE $where
    GROUP BY lh.id, lh.tanggal, lh.hari, lp.perusahaan
    ORDER BY lh.tanggal DESC, lp.perusahaan ASC";

$result = $db->query($sql);
$rows = [];
if ($result) {
  while ($r = $result->fetch_assoc())
    $rows[] = $r;
}

// Get list of dates for date filter
$dateList = [];
$dateResult = $db->query("SELECT DISTINCT tanggal FROM laporan_harian ORDER BY tanggal DESC LIMIT 30");
if ($dateResult) {
  while ($d = $dateResult->fetch_assoc())
    $dateList[] = $d['tanggal'];
}

// Get list of perusahaan
$perusahaanList = [];
$perusahaanResult = $db->query("SELECT DISTINCT perusahaan FROM laporan_penjualan ORDER BY perusahaan ASC");
if ($perusahaanResult) {
  while ($p = $perusahaanResult->fetch_assoc()) {
    $label = PERUSAHAAN_LIST[$p['perusahaan']] ?? $p['perusahaan'];
    $perusahaanList[$p['perusahaan']] = $label;
  }
}

// Calculate totals
$totalRevenue = array_sum(array_column($rows, 'total_revenue'));
$totalNett = array_sum(array_column($rows, 'total_nett'));
$totalBuku = array_sum(array_column($rows, 'total_buku'));

$pageTitle = 'Laporan Omset Harian';
$activePage = 'laporan-omset';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Laporan Omset Harian</h1>
    <p>Ringkasan revenue dan nett profit per hari berdasarkan perusahaan</p>
  </div>
  <a href="<?= BASE_URL ?>/pages/form.php" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <line x1="12" y1="5" x2="12" y2="19" />
      <line x1="5" y1="12" x2="19" y2="12" />
    </svg>
    Input Laporan Baru
  </a>
</div>

<!-- Stats Cards -->
<div class="stats-grid mb-24">
  <div class="stat-card">
    <div class="stat-icon si-green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="1" x2="12" y2="23" />
        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Revenue</div>
      <div class="stat-value small"><?= formatRupiah((int) $totalRevenue) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-orange">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
        <polyline points="16 7 22 7 22 13" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Nett Profit</div>
      <div class="stat-value small"><?= formatRupiah((int) $totalNett) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
        <polyline points="14 2 14 8 20 8" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Buku Cetak</div>
      <div class="stat-value small"><?= formatRupiah((int) $totalBuku) ?></div>
    </div>
  </div>
</div>

<!-- Filter -->
<div class="card mb-24">
  <div class="card-body" style="padding:14px 22px;">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
      <div class="field" style="min-width:180px;">
        <label>Filter Tanggal</label>
        <select name="tanggal" onchange="this.form.submit()">
          <option value="">Semua Tanggal</option>
          <?php foreach ($dateList as $d):
            $label = formatTanggalID($d);
            ?>
            <option value="<?= $d ?>" <?= $filterTanggal === $d ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="field" style="min-width:180px;">
        <label>Filter Perusahaan</label>
        <select name="perusahaan" onchange="this.form.submit()">
          <option value="">Semua Perusahaan</option>
          <?php foreach ($perusahaanList as $key => $label): ?>
            <option value="<?= $key ?>" <?= $filterPerusahaan === $key ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <?php if ($filterTanggal || $filterPerusahaan): ?>
        <a href="<?= BASE_URL ?>/pages/laporan-omset.php" class="btn btn-outline btn-sm">Reset Filter</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Omset Harian</h2>
    <span class="badge"><?= count($rows) ?> data</span>
  </div>
  <div class="table-wrap">
    <?php if (empty($rows)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
        </svg>
        <p>Tidak ada laporan ditemukan</p>
        <span>Coba ubah filter atau tambah laporan baru</span>
      </div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Perusahaan</th>
            <th>Revenue</th>
            <th>Nett Profit</th>
            <th>Buku Cetak</th>
            <th>Item</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="td-bold"><?= $r['hari'] ?>, <?= formatTanggalID($r['tanggal']) ?></td>
              <td><?= clean($r['perusahaan'] ? (PERUSAHAAN_LIST[$r['perusahaan']] ?? $r['perusahaan']) : '-') ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_revenue']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_nett']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_buku']) ?></td>
              <td><?= (int) $r['jumlah_item'] ?></td>
              <td>
                <div class="btn-group">
                  <a href="<?= BASE_URL ?>/pages/detail.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Lihat</a>
                  <a href="<?= BASE_URL ?>/pages/form.php?edit=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
