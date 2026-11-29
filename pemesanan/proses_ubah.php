<?php
require_once '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id_pemesanan     = isset($_POST['id_pemesanan']) ? trim($_POST['id_pemesanan']) : '';
$jumlah_peserta   = isset($_POST['jumlah_peserta']) ? (int) $_POST['jumlah_peserta'] : 0;
$status_pemesanan = isset($_POST['status_pemesanan']) ? trim($_POST['status_pemesanan']) : '';

$status_valid = ['Menunggu', 'Dikonfirmasi', 'Dibayar', 'Selesai'];

// Validasi input
if ($id_pemesanan === '' || $jumlah_peserta < 1 || !in_array($status_pemesanan, $status_valid, true)) {
    $msg = urlencode("Data tidak valid. Pastikan jumlah peserta minimal 1.");
    header("Location: index.php?notif={$msg}&notifType=danger");
    exit;
}

// Ambil harga paket terkait pemesanan untuk kalkulasi ulang total_harga
$stmt_cek = mysqli_prepare($conn, "
    SELECT pk.harga 
    FROM pemesanan p
    JOIN paket_travel pk ON p.id_paket = pk.id_paket
    WHERE p.id_pemesanan = ?
");
mysqli_stmt_bind_param($stmt_cek, "s", $id_pemesanan);
mysqli_stmt_execute($stmt_cek);
$res_cek = mysqli_stmt_get_result($stmt_cek);
$data_paket = mysqli_fetch_assoc($res_cek);
mysqli_stmt_close($stmt_cek);

if (!$data_paket) {
    $msg = urlencode("Data pemesanan {$id_pemesanan} tidak ditemukan.");
    header("Location: index.php?notif={$msg}&notifType=danger");
    exit;
}

$total_harga = (int)$data_paket['harga'] * $jumlah_peserta;

// Update data pemesanan
$stmt_upd = mysqli_prepare($conn, "
    UPDATE pemesanan 
    SET jumlah_peserta = ?, total_harga = ?, status_pemesanan = ?
    WHERE id_pemesanan = ?
");
mysqli_stmt_bind_param($stmt_upd, "iiss", $jumlah_peserta, $total_harga, $status_pemesanan, $id_pemesanan);

if (mysqli_stmt_execute($stmt_upd)) {
    mysqli_stmt_close($stmt_upd);
    $msg = urlencode("{$id_pemesanan} berhasil diperbarui.");
    header("Location: index.php?notif={$msg}&notifType=success");
    exit;
} else {
    mysqli_stmt_close($stmt_upd);
    $msg = urlencode("Gagal memperbarui {$id_pemesanan}.");
    header("Location: index.php?notif={$msg}&notifType=danger");
    exit;
}