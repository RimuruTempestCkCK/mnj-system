<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Require login
Auth::requireLogin();

$db = Database::getInstance();
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Load laporan header
$r = $db->query("SELECT * FROM laporan_harian WHERE id = $id");
$laporan = $r ? $r->fetch_assoc() : null;
if (!$laporan) {
  setFlash('error', 'Laporan tidak ditemukan.');
  redirect(BASE_URL . '/index.php');
}

// Load marketing
$rm = $db->query("SELECT * FROM laporan_marketing WHERE laporan_id = $id");
$marketing = [];
if ($rm)
  while ($row = $rm->fetch_assoc())
    $marketing[$row['nama_staff']] = $row;

// Load editors
$re = $db->query("SELECT * FROM laporan_editor WHERE laporan_id = $id ORDER BY urutan");
$editors = [];
if ($re)
  while ($row = $re->fetch_assoc())
    $editors[$row['staff_key']][] = $row;

// Load penjualan
$rp = $db->query("SELECT * FROM laporan_penjualan WHERE laporan_id = $id ORDER BY urutan");
$penjualan = [];
if ($rp)
  while ($row = $rp->fetch_assoc())
    $penjualan[] = $row;

// Totals
$totalNett = array_sum(array_column($penjualan, 'nett_profit'));
$totalRev = array_sum(array_column($penjualan, 'revenue'));
$totalBuku = array_sum(array_column($penjualan, 'buku_cetak'));

// WA text
$allMarketing = [];
foreach (STAFF_LIST as $key => $cfg) {
  if (isset($marketing[$key])) {
    $allMarketing[] = array_merge($marketing[$key], ['label' => $cfg['label'], 'nama_staff' => $key]);
  }
}
$allEditors = [];
foreach ($editors as $staffKey => $tasks) {
  foreach ($tasks as $t)
    $allEditors[] = $t;
}
$waText = generateWhatsAppText($laporan, $allMarketing, $allEditors, $penjualan);

$staffColors = ['mimi' => 'c1', 'ulya' => 'c2', 'sarianti' => 'c3', 'windi' => 'c4', 'mila' => 'c5', 'nala' => 'c6'];
$pageTitle = 'Detail Laporan — ' . formatTanggalID($laporan['tanggal']);
$activePage = 'riwayat';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Laporan Harian</h1>
    <p><?= $laporan['hari'] ?>, <?= formatTanggalID($laporan['tanggal']) ?></p>
  </div>
  <div class="btn-group">
    <a href="<?= BASE_URL ?>/pages/form.php?edit=<?= $id ?>" class="btn btn-outline">Edit</a>
    <button onclick="window.print()" class="btn btn-outline">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15">
        <polyline points="6 9 6 2 18 2 18 9" />
        <path d="M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2" />
        <rect x="6" y="14" width="12" height="8" />
      </svg>
      Cetak
    </button>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline">← Kembali</a>
  </div>
</div>

<!-- Tabs -->
<div class="tabs">
  <button class="tab-btn active" onclick="switchTab('tab-marketing', this)">Tim Marketing</button>
  <button class="tab-btn" onclick="switchTab('tab-penjualan', this)">Laporan Penjualan</button>
  <button class="tab-btn" onclick="switchTab('tab-wa', this)">
    <svg viewBox="0 0 24 24" fill="currentColor" width="14" height="14" style="vertical-align:-2px;margin-right:4px">
      <path
        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
    </svg>
    Copy WhatsApp
  </button>
</div>

<!-- TAB: Marketing -->
<div id="tab-marketing" class="tab-panel active">
  <div class="detail-grid">
    <?php foreach (STAFF_LIST as $key => $cfg):
      $m = $marketing[$key] ?? null;
      $color = $staffColors[$key] ?? 'c1';
      ?>
      <div class="detail-staff-card">
        <div class="dsc-header <?= $color ?>"><?= $cfg['label'] ?></div>
        <div class="dsc-body">
          <?php foreach (MARKETING_FIELDS as $fk => $fl):
            $v = $m[$fk] ?? null;
            $display = ($v !== null && $v !== '') ? ($fk === 'revenue' ? formatRupiah((int) $v) : $v) : '-';
            ?>
            <div class="dsc-row">
              <span class="dl"><?= $fl ?></span>
              <span class="dv <?= $fk === 'revenue' && $v ? 'highlight' : '' ?>"><?= $display ?></span>
            </div>
          <?php endforeach; ?>
        </div>
        <?php if ($cfg['editor_key'] && !empty($editors[$key])): ?>
          <div class="dsc-editor">
            <div class="dsc-editor-name">Editor: <?= $cfg['editor_label'] ?></div>
            <ol>
              <?php foreach ($editors[$key] as $t): ?>
                <li><?= clean($t['tugas']) ?></li>
              <?php endforeach; ?>
            </ol>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<!-- TAB: Penjualan -->
<div id="tab-penjualan" class="tab-panel">
  <!-- Summary stats -->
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
        <div class="stat-value small"><?= formatRupiah($totalRev) ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-orange">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="22 7 13.5 15.5 8.5 10.5 2 17" />
        </svg>
      </div>
      <div class="stat-info">
        <div class="stat-label">Total Nett Profit</div>
        <div class="stat-value small"><?= formatRupiah($totalNett) ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon si-blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="2" y="7" width="20" height="14" rx="2" />
          <path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16" />
        </svg>
      </div>
      <div class="stat-info">
        <div class="stat-label">Total Buku Cetak</div>
        <div class="stat-value small"><?= formatRupiah($totalBuku) ?></div>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h2>Detail Penjualan per Perusahaan</h2>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>Perusahaan</th>
            <th>Nett Profit</th>
            <th>Buku Cetak</th>
            <th>Revenue</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($penjualan as $i => $p): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td class="td-bold"><?= clean($p['perusahaan']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $p['nett_profit']) ?></td>
              <td class="td-num">
                <?= formatRupiah((int) $p['buku_cetak']) ?>
                <?php if ($p['buku_50pct']): ?>
                  <small style="color:var(--text3);font-weight:400;display:block;font-size:11px">
                    50% = <?= formatRupiah((int) $p['buku_50pct']) ?>
                  </small>
                <?php endif; ?>
              </td>
              <td class="td-num"><?= formatRupiah((int) $p['revenue']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="2">TOTAL</td>
            <td><?= formatRupiah($totalNett) ?></td>
            <td><?= formatRupiah($totalBuku) ?></td>
            <td><?= formatRupiah($totalRev) ?></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<!-- TAB: WhatsApp -->
<div id="tab-wa" class="tab-panel">
  <div class="card">
    <div class="card-header">
      <div class="card-icon ci-green">
        <svg viewBox="0 0 24 24" fill="currentColor">
          <path
            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z" />
        </svg>
      </div>
      <h2>Teks WhatsApp</h2>
      <button onclick="copyWAText()" class="btn btn-success btn-sm" style="margin-left:auto">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="15" height="15">
          <rect x="9" y="9" width="13" height="13" rx="2" />
          <path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" />
        </svg>
        Salin Teks
      </button>
    </div>
    <div class="card-body">
      <div class="wa-preview" id="waPreview"><?= htmlspecialchars($waText) ?></div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>