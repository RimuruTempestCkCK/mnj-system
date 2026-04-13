<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/auth.php';

// Require login
Auth::requireLogin();

$db = Database::getInstance();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : null;
$isEdit = $editId !== null;

// ============================================================
// LOAD EXISTING DATA (edit mode)
// ============================================================
$existing = [];
$existingMarketing = [];
$existingEditors = [];
$existingPenjualan = [];

if ($isEdit) {
  $r = $db->query("SELECT * FROM laporan_harian WHERE id = $editId");
  $existing = $r ? $r->fetch_assoc() : [];
  if (!$existing) {
    setFlash('error', 'Laporan tidak ditemukan.');
    redirect(BASE_URL . '/index.php');
  }
  $rm = $db->query("SELECT * FROM laporan_marketing WHERE laporan_id = $editId");
  if ($rm)
    while ($row = $rm->fetch_assoc())
      $existingMarketing[$row['nama_staff']] = $row;

  $re = $db->query("SELECT * FROM laporan_editor WHERE laporan_id = $editId ORDER BY urutan");
  if ($re)
    while ($row = $re->fetch_assoc())
      $existingEditors[$row['staff_key']][] = $row['tugas'];

  $rp = $db->query("SELECT * FROM laporan_penjualan WHERE laporan_id = $editId ORDER BY urutan");
  if ($rp)
    while ($row = $rp->fetch_assoc())
      $existingPenjualan[$row['perusahaan']] = $row;
}

// ============================================================
// HANDLE FORM SUBMIT
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $conn = $db->getConnection();
  $tanggal = $_POST['tanggal'] ?? date('Y-m-d');
  $hari = $db->escape($_POST['hari'] ?? '');
  $tanggal = $db->escape($tanggal);

  $conn->begin_transaction();
  try {
    // Upsert laporan_harian
    if ($isEdit) {
      $stmt = $db->prepare("UPDATE laporan_harian SET tanggal=?, hari=? WHERE id=?");
      $stmt->bind_param('ssi', $tanggal, $hari, $editId);
      $stmt->execute();
      $laporanId = $editId;
      // Delete children
      $db->query("DELETE FROM laporan_marketing WHERE laporan_id = $laporanId");
      $db->query("DELETE FROM laporan_editor   WHERE laporan_id = $laporanId");
      $db->query("DELETE FROM laporan_penjualan WHERE laporan_id = $laporanId");
    } else {
      $stmt = $db->prepare("INSERT INTO laporan_harian (tanggal, hari) VALUES (?, ?)");
      $stmt->bind_param('ss', $tanggal, $hari);
      $stmt->execute();
      $laporanId = $db->lastId();
    }

    // Insert marketing
    foreach (STAFF_LIST as $key => $cfg) {
      $label = $db->escape($cfg['label']);
      $keyE = $db->escape($key);
      $fields = [];
      $vals = [];
      foreach (MARKETING_FIELDS as $fk => $_) {
        $v = parseAngka($_POST[$key . '_' . $fk] ?? '');
        $fields[] = $fk;
        $vals[] = $v !== null ? $v : 'NULL';
      }
      $colStr = 'laporan_id, nama_staff, label, ' . implode(', ', $fields);
      $valStr = "$laporanId, '$keyE', '$label', " . implode(', ', $vals);
      $db->query("INSERT INTO laporan_marketing ($colStr) VALUES ($valStr)");

      // Editor tasks
      if ($cfg['editor_key']) {
        $editorName = $db->escape($cfg['editor_label']);
        $tasks = explode("\n", trim($_POST['editor_' . $cfg['editor_key']] ?? ''));
        $urutan = 1;
        foreach ($tasks as $task) {
          $task = trim($task);
          if ($task === '')
            continue;
          $taskE = $db->escape($task);
          $db->query("INSERT INTO laporan_editor (laporan_id, nama_editor, staff_key, urutan, tugas)
                                VALUES ($laporanId, '$editorName', '$keyE', $urutan, '$taskE')");
          $urutan++;
        }
      }
    }

    // Insert penjualan
    $urutan = 1;
    foreach (PERUSAHAAN_LIST as $pkey => $plabel) {
      $plabelE = $db->escape($plabel);
      $nett = parseAngka($_POST[$pkey . '_nett'] ?? '') ?? 0;
      $buku = parseAngka($_POST[$pkey . '_buku'] ?? '');
      $buku50 = parseAngka($_POST[$pkey . '_buku50'] ?? '');
      $rev = parseAngka($_POST[$pkey . '_revenue'] ?? '') ?? 0;
      $bukuVal = $buku !== null ? $buku : 'NULL';
      $buku50Val = $buku50 !== null ? $buku50 : 'NULL';
      $db->query("INSERT INTO laporan_penjualan (laporan_id, urutan, perusahaan, nett_profit, buku_cetak, buku_50pct, revenue)
                        VALUES ($laporanId, $urutan, '$plabelE', $nett, $bukuVal, $buku50Val, $rev)");
      $urutan++;
    }

    $conn->commit();
    setFlash('success', $isEdit ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil disimpan.');
    redirect(BASE_URL . '/pages/detail.php?id=' . $laporanId);

  } catch (Exception $e) {
    $conn->rollback();
    setFlash('error', 'Gagal menyimpan: ' . $e->getMessage());
  }
}

// ============================================================
// Helpers for pre-filling form
// ============================================================
function prefill(array $data, string $key, $default = ''): string
{
  return htmlspecialchars($data[$key] ?? $default, ENT_QUOTES);
}

function prefillInt(array $marketingByStaff, string $staff, string $field): string
{
  $v = $marketingByStaff[$staff][$field] ?? null;
  return $v !== null ? (string) $v : '';
}

/**
 * Safely get a string/text value from array, HTML-escaped.
 */
function prefillStr(array $data, string $key, string $default = ''): string
{
  return isset($data[$key]) && $data[$key] !== null
    ? htmlspecialchars((string) $data[$key], ENT_QUOTES)
    : $default;
}

/**
 * Safely get a rupiah-formatted number from array.
 * Returns formatted number string or empty string if not set / zero.
 */
function prefillRupiah(array $data, string $key): string
{
  return !empty($data[$key])
    ? number_format((int) $data[$key], 0, ',', '.')
    : '';
}

$days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
$pageTitle = $isEdit ? 'Edit Laporan' : 'Input Laporan Baru';
$activePage = 'form';

require_once __DIR__ . '/../includes/header.php';
?>

<div class="page-header">
  <div>
    <h1><?= $isEdit ? 'Edit Laporan' : 'Input Laporan Baru' ?></h1>
    <p><?= $isEdit ? 'Ubah data laporan yang sudah ada' : 'Isi form berikut untuk membuat laporan harian' ?></p>
  </div>
  <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline">← Kembali</a>
</div>

<form method="POST" action="" id="mainForm">

  <!-- INFO LAPORAN -->
  <div class="form-section mb-16">
    <div class="form-section-header">
      <div class="fsh-accent"></div>
      <h3>Informasi Laporan</h3>
    </div>
    <div class="form-section-body">
      <div class="grid-2">
        <div class="field">
          <label>Hari</label>
          <select name="hari" required>
            <?php foreach ($days as $d): ?>
              <option <?= isset($existing['hari']) && $existing['hari'] === $d ? 'selected' : '' ?>><?= $d ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Tanggal</label>
          <input type="date" name="tanggal" required
            value="<?= isset($existing['tanggal']) ? htmlspecialchars($existing['tanggal'], ENT_QUOTES) : date('Y-m-d') ?>">
        </div>
      </div>
    </div>
  </div>

  <!-- LAPORAN MARKETING -->
  <div class="form-section mb-16">
    <div class="form-section-header">
      <div class="fsh-accent orange"></div>
      <h3>Laporan Tim Marketing</h3>
    </div>
    <div class="form-section-body">

      <?php
      foreach (STAFF_LIST as $key => $cfg):
        $mk = isset($existingMarketing[$key]) ? $existingMarketing[$key] : [];
        ?>
        <div class="staff-block">
          <div class="staff-block-title"><?= htmlspecialchars($cfg['label'], ENT_QUOTES) ?></div>
          <div class="grid-4">
            <?php foreach (MARKETING_FIELDS as $fk => $fl): ?>
              <div class="field">
                <label><?= htmlspecialchars($fl, ENT_QUOTES) ?></label>
                <?php if ($fk === 'revenue'): ?>
                  <div class="rupiah-wrap">
                    <span class="rp-prefix">Rp</span>
                    <input type="text" name="<?= $key ?>_<?= $fk ?>" class="rupiah-input" placeholder="0"
                      value="<?= prefillRupiah($mk, $fk) ?>">
                  </div>
                <?php else: ?>
                  <input type="text" name="<?= $key ?>_<?= $fk ?>" placeholder="-" value="<?= prefillStr($mk, $fk) ?>">
                <?php endif; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <?php if (!empty($cfg['editor_key'])): ?>
            <div class="editor-sub">
              <div class="editor-sub-label">Editor: <?= htmlspecialchars($cfg['editor_label'] ?? '', ENT_QUOTES) ?></div>
              <div class="field">
                <label>Daftar Tugas (satu tugas per baris)</label>
                <textarea name="editor_<?= $cfg['editor_key'] ?>"
                  placeholder="Contoh:&#10;Edit layout jurnal free: 4&#10;Revisi artikel JISIP"><?php
                  if (isset($existingEditors[$key]) && is_array($existingEditors[$key])) {
                    echo htmlspecialchars(implode("\n", $existingEditors[$key]), ENT_QUOTES);
                  }
                  ?></textarea>
                <span class="field-hint">Ketik setiap tugas di baris baru, akan otomatis diberi nomor urut</span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>

    </div>
  </div>

  <!-- LAPORAN PENJUALAN -->
  <div class="form-section mb-16">
    <div class="form-section-header">
      <div class="fsh-accent green"></div>
      <h3>Laporan Penjualan Harian</h3>
    </div>
    <div class="form-section-body">
      <?php $no = 1;
      foreach (PERUSAHAAN_LIST as $pkey => $plabel):
        $pp = isset($existingPenjualan[$plabel]) ? $existingPenjualan[$plabel] : [];
        ?>
        <div class="staff-block">
          <div class="staff-block-title"><?= $no++ ?>. <?= htmlspecialchars($plabel, ENT_QUOTES) ?></div>
          <div class="grid-3">
            <div class="field">
              <label>Nett Profit (Rp)</label>
              <div class="rupiah-wrap">
                <span class="rp-prefix">Rp</span>
                <input type="text" name="<?= $pkey ?>_nett" class="rupiah-input" placeholder="0"
                  value="<?= prefillRupiah($pp, 'nett_profit') ?>">
              </div>
            </div>
            <div class="field">
              <label>Buku Cetak (Rp)</label>
              <div class="rupiah-wrap">
                <span class="rp-prefix">Rp</span>
                <input type="text" name="<?= $pkey ?>_buku" class="rupiah-input" placeholder="0 atau kosongkan"
                  value="<?= prefillRupiah($pp, 'buku_cetak') ?>">
              </div>
            </div>
            <div class="field">
              <label>50% Buku Cetak (opsional)</label>
              <div class="rupiah-wrap">
                <span class="rp-prefix">Rp</span>
                <input type="text" name="<?= $pkey ?>_buku50" class="rupiah-input" placeholder="kosongkan jika tidak ada"
                  value="<?= prefillRupiah($pp, 'buku_50pct') ?>">
              </div>
            </div>
            <div class="field">
              <label>Revenue (Rp)</label>
              <div class="rupiah-wrap">
                <span class="rp-prefix">Rp</span>
                <input type="text" name="<?= $pkey ?>_revenue" class="rupiah-input" placeholder="0"
                  value="<?= prefillRupiah($pp, 'revenue') ?>">
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- SUBMIT -->
  <div class="btn-group mt-16">
    <button type="submit" class="btn btn-primary btn-lg">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M19 21H5a2 2 0 01-2-2V5a2 2 0 012-2h11l5 5v11a2 2 0 01-2 2z" />
        <polyline points="17 21 17 13 7 13 7 21" />
        <polyline points="7 3 7 8 15 8" />
      </svg>
      <?= $isEdit ? 'Perbarui Laporan' : 'Simpan Laporan' ?>
    </button>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-outline btn-lg">Batal</a>
  </div>

</form>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>