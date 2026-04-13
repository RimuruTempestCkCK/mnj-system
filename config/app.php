<?php
/**
 * Konfigurasi Aplikasi & Helper Functions
 */

define('APP_NAME', 'Management System');
define('APP_VERSION', '1.0.0');
define('BASE_URL', '/mnj-system'); // Sesuaikan dengan path server Anda

// ============================================================
// Daftar Staff Marketing
// ============================================================
define('STAFF_LIST', [
    'mimi'     => ['label' => 'Mimi - SII',        'editor_key' => 'dhea', 'editor_label' => 'Dhea'],
    'ulya'     => ['label' => 'Ulya - Submit',      'editor_key' => 'dila', 'editor_label' => 'Dila'],
    'sarianti' => ['label' => 'Sarianti - Nexus',   'editor_key' => null],
    'windi'    => ['label' => 'Windi - Felicia',    'editor_key' => null],
    'mila'     => ['label' => 'Mila - Simu',        'editor_key' => null],
    'nala'     => ['label' => 'Nala / PBI',         'editor_key' => null],
]);

// ============================================================
// Field Marketing
// ============================================================
define('MARKETING_FIELDS', [
    'revenue'        => 'Revenue',
    'invite'         => 'Invite',
    'bablast'        => 'Bablast',
    'issn_free'      => 'ISSN Free',
    'share_fb_grup'  => 'Share FB Grup',
    'share_fb_story' => 'Share FB Story',
    'share_feed_fb'  => 'Share Feed FB',
    'share_tiktok'   => 'Share TikTok',
    'share_ig_story' => 'Share IG Story',
    'share_feed_ig'  => 'Share Feed IG',
    'share_wag'      => 'Share WAG',
    'share_story_wa' => 'Share Story WA',
]);

// ============================================================
// Daftar Perusahaan
// ============================================================
define('PERUSAHAAN_LIST', [
    'bravo'    => 'Bravo Press',
    'pbi'      => 'PBI',
    'lei'      => 'LEI',
    'gemilang' => 'Gemilang',
    'dpb'      => 'DPB',
    'langsung' => 'Langsung Terbit',
    'luminary' => 'Luminary Press',
    'nulis'    => 'Nulis Hemat',
    'menara'   => 'Menara',
]);

// ============================================================
// Helper Functions
// ============================================================

/**
 * Format angka ke format Rupiah
 */
function formatRupiah(?int $value, bool $prefix = true): string {
    if ($value === null || $value === 0) return '-';
    $formatted = number_format($value, 0, ',', '.');
    return $prefix ? 'Rp ' . $formatted : $formatted;
}

/**
 * Parse string angka (termasuk format rupiah) ke integer
 */
function parseAngka(?string $val): ?int {
    if ($val === null || trim($val) === '' || trim($val) === '-') return null;
    $clean = preg_replace('/[^\d]/', '', $val);
    return $clean !== '' ? (int)$clean : null;
}

/**
 * Format tanggal Indonesia
 */
function formatTanggalID(string $date): string {
    $bulan = [
        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
        '04' => 'April',   '05' => 'Mei',       '06' => 'Juni',
        '07' => 'Juli',    '08' => 'Agustus',   '09' => 'September',
        '10' => 'Oktober', '11' => 'November',  '12' => 'Desember',
    ];
    $parts = explode('-', $date);
    if (count($parts) !== 3) return $date;
    return (int)$parts[2] . ' ' . ($bulan[$parts[1]] ?? $parts[1]) . ' ' . $parts[0];
}

/**
 * Redirect helper
 */
function redirect(string $url): never {
    header('Location: ' . $url);
    exit;
}

/**
 * Flash message
 */
function setFlash(string $type, string $msg): void {
    if (!isset($_SESSION)) session_start();
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    if (!isset($_SESSION)) session_start();
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/**
 * Sanitize input
 */
function clean(?string $val): string {
    return htmlspecialchars(trim($val ?? ''), ENT_QUOTES, 'UTF-8');
}

/**
 * Generate teks WhatsApp dari data laporan
 */
function generateWhatsAppText(array $laporan, array $marketing, array $editors, array $penjualan): string {
    $tgl = formatTanggalID($laporan['tanggal']);
    $text = "*Laporan Harian*\n";
    $text .= "Hari/tanggal : {$laporan['hari']}, {$tgl}\n\n";

    foreach ($marketing as $m) {
        $text .= "*{$m['label']}*\n";
        foreach (MARKETING_FIELDS as $key => $label) {
            $val = $m[$key] ?? null;
            $display = ($val !== null && $val !== '') ? $val : '-';
            $text .= "- {$label} : {$display}\n";
        }

        // Cek editor
        $staffConfig = STAFF_LIST[$m['nama_staff']] ?? null;
        if ($staffConfig && $staffConfig['editor_key']) {
            $editorKey = $staffConfig['editor_key'];
            $editorLabel = $staffConfig['editor_label'];
            $editorTasks = array_filter($editors, fn($e) => $e['staff_key'] === $m['nama_staff']);
            if (!empty($editorTasks)) {
                $text .= " *Editor : {$editorLabel}*\n";
                foreach ($editorTasks as $i => $t) {
                    $text .= ($i + 1) . ". {$t['tugas']}\n";
                }
            }
        }
        $text .= "\n";
    }

    $text .= "*Laporan Penjualan Harian*\n";
    $text .= "{$tgl}\n\n";

    foreach ($penjualan as $i => $p) {
        $no = $i + 1;
        $text .= "*{$no}. {$p['perusahaan']}*\n";
        $text .= "* Nett Profit : " . formatRupiah($p['nett_profit']) . "\n";
        $buku = $p['buku_cetak'] ? formatRupiah($p['buku_cetak']) : '-';
        if ($p['buku_50pct']) {
            $buku .= " *(50% " . formatRupiah($p['buku_50pct']) . ")*";
        }
        $text .= "* Buku Cetak : {$buku}\n";
        $text .= "* Revenue : " . formatRupiah($p['revenue']) . "\n\n";
    }

    return $text;
}
