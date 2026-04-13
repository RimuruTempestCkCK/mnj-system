<?php
session_start();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/app.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    setFlash('error', 'ID tidak valid.');
    redirect(BASE_URL . '/index.php');
}

$db = Database::getInstance();
$r = $db->query("SELECT id FROM laporan_harian WHERE id = $id");
if (!$r || !$r->fetch_assoc()) {
    setFlash('error', 'Laporan tidak ditemukan.');
    redirect(BASE_URL . '/index.php');
}

// CASCADE delete will handle children
$db->query("DELETE FROM laporan_harian WHERE id = $id");
setFlash('success', 'Laporan berhasil dihapus.');
redirect(BASE_URL . '/pages/riwayat.php');
