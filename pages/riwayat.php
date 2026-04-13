<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Require login
Auth::requireLogin();

$db = Database::getInstance();

// Filter by month
$filterBulan = $_GET['bulan'] ?? '';
$where = '';
if ($filterBulan) {
  $fb = $db->escape($filterBulan);
  $where = "WHERE DATE_FORMAT(tanggal, '%Y-%m') = '$fb'";
}

$result = $db->query("SELECT * FROM v_summary_harian $where ORDER BY tanggal DESC");
$rows = [];
if ($result)
  while ($r = $result->fetch_assoc())
    $rows[] = $r;

// Month list for filter
$months = $db->query("SELECT DISTINCT DATE_FORMAT(tanggal, '%Y-%m') as bln FROM laporan_harian ORDER BY bln DESC");
$monthList = [];
if ($months)
  while ($m = $months->fetch_assoc())
    $monthList[] = $m['bln'];

$pageTitle = 'Riwayat Laporan';
$activePage = 'riwayat';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Riwayat Laporan</h1>
    <p>Semua laporan harian yang tersimpan</p>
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
        <a href="?" class="btn btn-outline btn-sm">Reset Filter</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h2>Daftar Laporan</h2>
    <span class="badge"><?= count($rows) ?> laporan</span>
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
            <th>Hari/Tanggal</th>
            <th>Total Invite</th>
            <th>Total Bablast</th>
            <th>Total Nett Profit</th>
            <th>Total Revenue</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="td-bold"><?= clean($r['hari']) ?>, <?= formatTanggalID($r['tanggal']) ?></td>
              <td><?= number_format((int) $r['total_invite'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $r['total_bablast'], 0, ',', '.') ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_nett']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_revenue']) ?></td>
              <td>
                <div class="btn-group">
                  <a href="<?= BASE_URL ?>/pages/detail.php?id=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Lihat</a>
                  <a href="<?= BASE_URL ?>/pages/form.php?edit=<?= $r['id'] ?>" class="btn btn-outline btn-sm">Edit</a>
                  <button
                    onclick="confirmDelete('<?= BASE_URL ?>/api/delete.php?id=<?= $r['id'] ?>', '<?= formatTanggalID($r['tanggal']) ?>')"
                    class="btn btn-danger btn-sm">Hapus</button>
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