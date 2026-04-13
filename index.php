<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/auth.php';

// Require login
Auth::requireLogin();

$pageTitle = 'Dashboard';
$activePage = 'dashboard';
$db = Database::getInstance();

// Fetch summary recent 10
$result = $db->query("SELECT * FROM v_summary_harian ORDER BY tanggal DESC LIMIT 10");
$rows = [];
if ($result) {
  while ($r = $result->fetch_assoc())
    $rows[] = $r;
}

// Last laporan stats
$latest = $rows[0] ?? null;

// Total this month
$bulan = date('Y-m');
$r = $db->query("SELECT SUM(revenue) as tr, SUM(nett_profit) as tn FROM laporan_penjualan lp
                 JOIN laporan_harian lh ON lh.id = lp.laporan_id
                 WHERE DATE_FORMAT(lh.tanggal, '%Y-%m') = '$bulan'");
$monthly = $r ? $r->fetch_assoc() : ['tr' => 0, 'tn' => 0];

// Fetch data for charts - Last 30 days revenue trend
$chartData = $db->query("
  SELECT 
    lh.tanggal,
    lh.hari,
    COALESCE(SUM(lp.revenue), 0) as revenue,
    COALESCE(SUM(lp.nett_profit), 0) as nett_profit,
    COALESCE(SUM(lm.invite), 0) as total_invite,
    COALESCE(SUM(lm.bablast), 0) as total_bablast
  FROM laporan_harian lh
  LEFT JOIN laporan_penjualan lp ON lh.id = lp.laporan_id
  LEFT JOIN laporan_marketing lm ON lh.id = lm.laporan_id
  WHERE lh.tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
  GROUP BY lh.tanggal, lh.hari
  ORDER BY lh.tanggal ASC
");
$chartDates = [];
$chartRevenue = [];
$chartProfit = [];
$chartInvite = [];
$chartBablast = [];
if ($chartData) {
  while ($cd = $chartData->fetch_assoc()) {
    $chartDates[] = formatTanggalID($cd['tanggal']);
    $chartRevenue[] = (int) $cd['revenue'];
    $chartProfit[] = (int) $cd['nett_profit'];
    $chartInvite[] = (int) $cd['total_invite'];
    $chartBablast[] = (int) $cd['total_bablast'];
  }
}

// Fetch staff performance data
$staffData = $db->query("
  SELECT 
    lm.nama_staff,
    lm.label,
    COALESCE(SUM(lm.revenue), 0) as total_revenue,
    COALESCE(SUM(lm.invite), 0) as total_invite,
    COALESCE(SUM(lm.bablast), 0) as total_bablast
  FROM laporan_marketing lm
  WHERE lm.laporan_id IN (
    SELECT id FROM laporan_harian 
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
  )
  GROUP BY lm.nama_staff, lm.label
  ORDER BY total_revenue DESC
");
$staffLabels = [];
$staffRevenues = [];
$staffInvites = [];
if ($staffData) {
  while ($sd = $staffData->fetch_assoc()) {
    $staffLabels[] = $sd['label'];
    $staffRevenues[] = (int) $sd['total_revenue'];
    $staffInvites[] = (int) $sd['total_invite'];
  }
}

// Fetch company performance data
$companyData = $db->query("
  SELECT 
    lp.perusahaan,
    COALESCE(SUM(lp.revenue), 0) as total_revenue,
    COALESCE(SUM(lp.nett_profit), 0) as total_nett
  FROM laporan_penjualan lp
  WHERE lp.laporan_id IN (
    SELECT id FROM laporan_harian 
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
  )
  GROUP BY lp.perusahaan
  ORDER BY total_revenue DESC
");
$companyLabels = [];
$companyRevenues = [];
if ($companyData) {
  while ($cd = $companyData->fetch_assoc()) {
    $label = PERUSAHAAN_LIST[$cd['perusahaan']] ?? $cd['perusahaan'];
    $companyLabels[] = $label;
    $companyRevenues[] = (int) $cd['total_revenue'];
  }
}

$extraJs = "
<script src='https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js'></script>
<script>
// Trend Chart - Revenue & Profit
const trendCtx = document.getElementById('trendChart')?.getContext('2d');
if (trendCtx) {
  new Chart(trendCtx, {
    type: 'line',
    data: {
      labels: " . json_encode($chartDates) . ",
      datasets: [
        {
          label: 'Revenue',
          data: " . json_encode($chartRevenue) . ",
          borderColor: '#4e73df',
          backgroundColor: 'rgba(78, 115, 223, 0.1)',
          borderWidth: 2,
          fill: true,
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: '#4e73df',
          pointBorderColor: '#fff',
          pointBorderWidth: 2
        },
        {
          label: 'Nett Profit',
          data: " . json_encode($chartProfit) . ",
          borderColor: '#34c77b',
          backgroundColor: 'rgba(52, 199, 123, 0.1)',
          borderWidth: 2,
          fill: false,
          tension: 0.4,
          pointRadius: 4,
          pointBackgroundColor: '#34c77b',
          pointBorderColor: '#fff',
          pointBorderWidth: 2
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: {
          position: 'top',
          labels: { usePointStyle: true, padding: 15 }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          ticks: { callback: function(v) { return 'Rp' + (v/1000000).toFixed(1) + 'M'; } }
        }
      }
    }
  });
}

// Staff Performance Chart
const staffCtx = document.getElementById('staffChart')?.getContext('2d');
if (staffCtx) {
  new Chart(staffCtx, {
    type: 'bar',
    data: {
      labels: " . json_encode($staffLabels) . ",
      datasets: [
        {
          label: 'Revenue',
          data: " . json_encode($staffRevenues) . ",
          backgroundColor: '#4e73df'
        },
        {
          label: 'Invite',
          data: " . json_encode($staffInvites) . ",
          backgroundColor: '#34c77b'
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: { position: 'top', labels: { usePointStyle: true, padding: 15 } }
      },
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
}

// Company Revenue Chart
const companyCtx = document.getElementById('companyChart')?.getContext('2d');
if (companyCtx) {
  new Chart(companyCtx, {
    type: 'doughnut',
    data: {
      labels: " . json_encode($companyLabels) . ",
      datasets: [{
        data: " . json_encode($companyRevenues) . ",
        backgroundColor: [
          '#4e73df', '#34c77b', '#f79f1f', '#e05c5c', '#6c5ce7', 
          '#00b894', '#fd79a8', '#fdcb6e', '#6f86d6', '#e84393'
        ],
        borderColor: '#fff',
        borderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: { position: 'bottom', labels: { usePointStyle: true, padding: 15 } }
      }
    }
  });
}

// Activity Chart - Invite & Bablast
const activityCtx = document.getElementById('activityChart')?.getContext('2d');
if (activityCtx) {
  new Chart(activityCtx, {
    type: 'bar',
    data: {
      labels: " . json_encode($chartDates) . ",
      datasets: [
        {
          label: 'Invite',
          data: " . json_encode($chartInvite) . ",
          backgroundColor: '#4e73df'
        },
        {
          label: 'Bablast',
          data: " . json_encode($chartBablast) . ",
          backgroundColor: '#f79f1f'
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: true,
      plugins: {
        legend: { position: 'top', labels: { usePointStyle: true, padding: 15 } }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
}
</script>
";

require_once __DIR__ . '/includes/header.php';
?>

<div class="page-header">
  <div>
    <h1>Dashboard</h1>
    <p>Ringkasan laporan harian tim</p>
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
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon si-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <rect x="2" y="3" width="20" height="14" rx="2" />
        <line x1="8" y1="21" x2="16" y2="21" />
        <line x1="12" y1="17" x2="12" y2="21" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Total Laporan</div>
      <div class="stat-value"><?= count($rows) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="stat-icon si-green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="12" y1="1" x2="12" y2="23" />
        <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
      </svg>
    </div>
    <div class="stat-info">
      <div class="stat-label">Revenue Bulan Ini</div>
      <div class="stat-value small"><?= formatRupiah((int) ($monthly['tr'] ?? 0)) ?></div>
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
      <div class="stat-label">Nett Profit Bulan Ini</div>
      <div class="stat-value small"><?= formatRupiah((int) ($monthly['tn'] ?? 0)) ?></div>
    </div>
  </div>
  <?php if ($latest): ?>
    <div class="stat-card">
      <div class="stat-icon si-teal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10" />
          <polyline points="12 6 12 12 16 14" />
        </svg>
      </div>
      <div class="stat-info">
        <div class="stat-label">Laporan Terakhir</div>
        <div class="stat-value small"><?= formatTanggalID($latest['tanggal']) ?></div>
      </div>
    </div>
  <?php endif; ?>
</div>

<!-- Charts Section -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
  <!-- Trend Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon ci-blue">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <polyline points="23 6 13.5 15.5 8.5 10.5 1 17" />
          <polyline points="17 6 23 6 23 12" />
        </svg>
      </div>
      <h2>Trend Revenue & Profit</h2>
    </div>
    <div class="card-body" style="padding: 20px;">
      <canvas id="trendChart" style="max-height: 300px;"></canvas>
    </div>
  </div>

  <!-- Activity Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon ci-green">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <rect x="3" y="3" width="7" height="7" />
          <rect x="14" y="3" width="7" height="7" />
          <rect x="14" y="14" width="7" height="7" />
          <rect x="3" y="14" width="7" height="7" />
        </svg>
      </div>
      <h2>Invite & Bablast Trend</h2>
    </div>
    <div class="card-body" style="padding: 20px;">
      <canvas id="activityChart" style="max-height: 300px;"></canvas>
    </div>
  </div>
</div>

<!-- Staff & Company Section -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 24px;">
  <!-- Staff Performance Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon ci-orange">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
          <circle cx="9" cy="7" r="4" />
          <path d="M23 21v-2a4 4 0 00-3-3.87" />
          <path d="M16 3.13a4 4 0 010 7.75" />
        </svg>
      </div>
      <h2>Kinerja Karyawan - 30 Hari</h2>
    </div>
    <div class="card-body" style="padding: 20px;">
      <canvas id="staffChart" style="max-height: 300px;"></canvas>
    </div>
  </div>

  <!-- Company Revenue Chart -->
  <div class="card">
    <div class="card-header">
      <div class="card-icon ci-teal">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <line x1="12" y1="1" x2="12" y2="23" />
          <path d="M17 5H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6" />
        </svg>
      </div>
      <h2>Revenue per Perusahaan - 30 Hari</h2>
    </div>
    <div class="card-body" style="padding: 20px;">
      <canvas id="companyChart" style="max-height: 300px;"></canvas>
    </div>
  </div>
</div>

<!-- Recent Reports Table -->
<div class="card">
  <div class="card-header">
    <div class="card-icon ci-blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
        <polyline points="14 2 14 8 20 8" />
      </svg>
    </div>
    <h2>Laporan Terbaru</h2>
    <span class="badge"><?= count($rows) ?> data</span>
  </div>
  <div class="table-wrap">
    <?php if (empty($rows)): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z" />
        </svg>
        <p>Belum ada laporan</p>
        <span>Klik "Input Laporan Baru" untuk mulai</span>
      </div>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Total Invite</th>
            <th>Total Bablast</th>
            <th>Total Revenue</th>
            <th>Nett Profit</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="td-bold"><?= $r['hari'] ?>, <?= formatTanggalID($r['tanggal']) ?></td>
              <td><?= number_format((int) $r['total_invite'], 0, ',', '.') ?></td>
              <td><?= number_format((int) $r['total_bablast'], 0, ',', '.') ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_revenue']) ?></td>
              <td class="td-num"><?= formatRupiah((int) $r['total_nett']) ?></td>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>