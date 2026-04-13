<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

Auth::requireLogin();
$db = Database::getInstance();

$filterBulan = $_GET['bulan'] ?? '';
$where = '';
if ($filterBulan) {
  $fb = $db->escape($filterBulan);
  $where = "WHERE DATE_FORMAT(lh.tanggal, '%Y-%m') = '$fb'";
}

$sql = "SELECT lm.nama_staff, lm.label,
               COALESCE(SUM(lm.revenue), 0) AS total_revenue,
               COALESCE(SUM(lm.invite), 0) AS total_invite,
               COALESCE(SUM(lm.bablast), 0) AS total_bablast,
               COALESCE(SUM(lm.issn_free), 0) AS total_issn_free,
               COALESCE(SUM(lm.share_fb_grup), 0) AS total_share_fb_grup,
               COALESCE(SUM(lm.share_fb_story), 0) AS total_share_fb_story,
               COALESCE(SUM(lm.share_feed_fb), 0) AS total_share_feed_fb,
               COALESCE(SUM(lm.share_tiktok), 0) AS total_share_tiktok,
               COALESCE(SUM(lm.share_ig_story), 0) AS total_share_ig_story,
               COALESCE(SUM(lm.share_feed_ig), 0) AS total_share_feed_ig,
               COALESCE(SUM(lm.share_wag), 0) AS total_share_wag,
               COALESCE(SUM(lm.share_story_wa), 0) AS total_share_story_wa,
               COUNT(DISTINCT lm.laporan_id) AS laporan_count
        FROM laporan_marketing lm
        JOIN laporan_harian lh ON lm.laporan_id = lh.id
        $where
        GROUP BY lm.nama_staff, lm.label
        ORDER BY total_revenue DESC";

$result = $db->query($sql);
$rows = [];
if ($result) {
  while ($row = $result->fetch_assoc()) {
    $rows[] = $row;
  }
}

$months = $db->query("SELECT DISTINCT DATE_FORMAT(tanggal, '%Y-%m') as bln FROM laporan_harian ORDER BY bln DESC");
$monthList = [];
if ($months) {
  while ($m = $months->fetch_assoc()) {
    $monthList[] = $m['bln'];
  }
}

$totalRevenue = array_sum(array_map(fn($item) => (int) $item['total_revenue'], $rows));
$totalInvite = array_sum(array_map(fn($item) => (int) $item['total_invite'], $rows));
$totalBablast = array_sum(array_map(fn($item) => (int) $item['total_bablast'], $rows));

$pageTitle = 'Kinerja Karyawan';
$activePage = 'kinerja';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Kinerja Karyawan</h1>
    <p>Ringkasan kinerja marketing per staff berdasarkan data laporan</p>
  </div>
  <a href="<?= BASE_URL ?>/pages/form.php" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <line x1="12" y1="5" x2="12" y2="19" />
      <line x1="5" y1="12" x2="19" y2="12" />
    </svg>
    Tambah Laporan Baru
  </a>
</div>

<div class="card mb-24">
  <div class="card-body" style="padding:14px 22px;">
    <form method="GET" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
      <div class="field" style="min-width:220px;">
        <label>Filter Bulan</label>
        <select name="bulan" onchange="this.form.submit()">
          <option value="">Semua Bulan</option>
          <?php foreach ($monthList as $ml):
            $parts = explode('-', $ml);
            $bulanNames = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
            $label = $bulanNames[(int) $parts[1]] . ' ' . $parts[0];
            ?>
            <option value="<?= $ml ?>" <?= $filterBulan === $ml ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php if ($filterBulan): ?>
        <a href="<?= BASE_URL ?>/pages/kinerja.php" class="btn btn-outline btn-sm">Reset Filter</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon si-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M4 19h16" />
        <path d="M4 15h10" />
        <path d="M4 11h16" />
        <path d="M4 7h10" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Revenue</div>
      <div class="stat-value small"><?= formatRupiah((int) $totalRevenue) ?></div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon si-green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M5 12h14" />
        <path d="M12 5l7 7-7 7" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Invite</div>
      <div class="stat-value"><?= number_format((int) $totalInvite, 0, ',', '.') ?></div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon si-orange">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 4l8 8-8 8-8-8 8-8z" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Bablast</div>
      <div class="stat-value"><?= number_format((int) $totalBablast, 0, ',', '.') ?></div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon si-teal">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="12" cy="12" r="10" />
        <polyline points="12 8 12 12 14 14" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Staff Terlapor</div>
      <div class="stat-value"><?= count($rows) ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Detail Kinerja Per Karyawan</h2>
    <span class="badge"><?= count($rows) ?> staff</span>
  </div>
  <div class="table-wrap">
    <?php if (empty($rows)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
        </svg>
        <p>Tidak ada data kinerja</p>
        <span>Coba ubah filter bulan atau tambahkan laporan baru</span>
      </div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Staff</th>
            <th>Total Revenue</th>
            <th>Total Invite</th>
            <th>Total Bablast</th>
            <th>ISSN Free</th>
            <th>Laporan</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $index => $row): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td class="td-bold"><?= clean($row['label']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $row['total_revenue']) ?></td>
              <td><?= number_format((int) $row['total_invite'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $row['total_bablast'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $row['total_issn_free'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $row['laporan_count'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
