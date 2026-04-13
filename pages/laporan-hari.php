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
$filterStaff = $_GET['staff'] ?? '';

// Build WHERE clause
$where = "1=1";
if ($filterTanggal) {
  $ft = $db->escape($filterTanggal);
  $where .= " AND lh.tanggal = '$ft'";
}
if ($filterStaff) {
  $fs = $db->escape($filterStaff);
  $where .= " AND lm.nama_staff = '$fs'";
}

// Query laporan with filters
$sql = "SELECT 
        lh.id,
        lh.tanggal,
        lh.hari,
        lm.nama_staff,
        lm.label,
        COALESCE(SUM(lm.revenue), 0) AS total_revenue,
        COALESCE(SUM(lm.invite), 0) AS total_invite,
        COALESCE(SUM(lm.bablast), 0) AS total_bablast,
        COALESCE(SUM(COALESCE(lp.nett_profit, 0)), 0) AS total_nett
    FROM laporan_harian lh
    LEFT JOIN laporan_marketing lm ON lh.id = lm.laporan_id
    LEFT JOIN laporan_penjualan lp ON lh.id = lp.laporan_id
    WHERE $where
    GROUP BY lh.id, lh.tanggal, lh.hari, lm.nama_staff, lm.label
    ORDER BY lh.tanggal DESC, lm.label ASC";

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

// Get list of staff
$staffList = [];
foreach (STAFF_LIST as $key => $cfg) {
  $staffList[$key] = $cfg['label'];
}

$pageTitle = 'Laporan Harian';
$activePage = 'laporan-hari';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Laporan Harian</h1>
    <p>Filter laporan berdasarkan tanggal dan karyawan</p>
  </div>
  <a href="<?= BASE_URL ?>/pages/form.php" class="btn btn-primary">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
      <line x1="12" y1="5" x2="12" y2="19" />
      <line x1="5" y1="12" x2="19" y2="12" />
    </svg>
    Laporan Baru
  </a>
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
        <label>Filter Karyawan</label>
        <select name="staff" onchange="this.form.submit()">
          <option value="">Semua Karyawan</option>
          <?php foreach ($staffList as $key => $label): ?>
            <option value="<?= $key ?>" <?= $filterStaff === $key ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <?php if ($filterTanggal || $filterStaff): ?>
        <a href="<?= BASE_URL ?>/pages/laporan-hari.php" class="btn btn-outline btn-sm">Reset Filter</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Laporan Harian</h2>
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
            <th>Karyawan</th>
            <th>Revenue</th>
            <th>Invite</th>
            <th>Bablast</th>
            <th>Nett Profit</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="td-bold"><?= $r['hari'] ?>, <?= formatTanggalID($r['tanggal']) ?></td>
              <td><?= clean($r['label']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_revenue']) ?></td>
              <td><?= number_format((int) $r['total_invite'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $r['total_bablast'], 0, ',', '.') ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_nett']) ?></td>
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
