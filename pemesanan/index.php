<?php
// require_once '../config/koneksi.php';
require_once __DIR__ . '/../config/koneksi.php'; // sesuaikan path file helper Anda
                function formatTanggalIndo($tanggal)
{
    if (empty($tanggal) || $tanggal === '0000-00-00' || $tanggal === '0000-00-00 00:00:00') {
        return '-';
    }

    $timestamp = strtotime($tanggal);
    if ($timestamp === false) {
        return htmlspecialchars((string) $tanggal, ENT_QUOTES, 'UTF-8');
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $tgl = date('j', $timestamp);
    $bln = $bulan[(int) date('n', $timestamp)];
    $thn = date('Y', $timestamp);

    return "{$tgl} {$bln} {$thn}";
}
function badgeStatusPemesanan($status)
{
    return match ($status) {
        'Menunggu'     => 'badge-warning',
        'Dikonfirmasi' => 'badge-info',
        'Dibayar'      => 'badge-success',
        'Selesai'      => 'badge-secondary',
        default        => 'badge-neutral',
    };
}

// Pencarian data dari input #searchbox (opsional via GET ?q=...)
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($keyword !== '') {
    $like = '%' . $keyword . '%';
    $stmt = mysqli_prepare($conn, "
        SELECT 
            p.id_pemesanan,
            p.id_pelanggan,
            pk.nama_paket AS jenis_paket,
            p.tanggal_pemesanan,
            p.total_harga,
            p.jumlah_peserta,
            p.status_pemesanan
        FROM pemesanan p
        LEFT JOIN paket_travel pk ON p.id_paket = pk.id_paket
        WHERE p.id_pemesanan LIKE ? 
           OR p.id_pelanggan LIKE ? 
           OR pk.nama_paket LIKE ? 
           OR p.status_pemesanan LIKE ?
        ORDER BY p.id_pemesanan ASC
    ");
    mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "
        SELECT 
            p.id_pemesanan,
            p.id_pelanggan,
            pk.nama_paket AS jenis_paket,
            p.tanggal_pemesanan,
            p.total_harga,
            p.jumlah_peserta,
            p.status_pemesanan
        FROM pemesanan p
        LEFT JOIN paket_travel pk ON p.id_paket = pk.id_paket
        ORDER BY p.id_pemesanan ASC
    ");
}

$daftar_pemesanan = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $daftar_pemesanan[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="description" content="Panel admin EksploreKepri untuk mengelola paket, jadwal, pemesanan, dan pembayaran.">
  <meta name="theme-color" content="#123527">
  <meta name="color-scheme" content="light">
  <title>Pemesanan — EksploreKepri Panel Admin</title>
  <link rel="icon" href="../logo.png">
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="../notif.css">
</head>

<body>
  <a class="skip-link" href="#content">Lompat ke konten utama</a>

  <div class="shell">
    <aside class="sidebar" id="sidebar" aria-label="Navigasi utama">
      <div class="side-brand">
        <div class="brand-badge" aria-hidden="true">E</div>
        <div>
          <div class="t1">EksploreKepri</div>
          <div class="t2">Travel Admin</div>
        </div>
      </div>

      <nav class="nav" id="nav" aria-label="Menu">
          <a href="../dashboard/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
            <span>Dashboard</span>
          </a>
          <a href="../paket-travel/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
            <span>Paket Travel</span>
          </a>
          <a href="../jadwal-perjalanan/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M3 9h18M8 2v4M16 2v4"/></svg>
            <span>Jadwal Perjalanan</span>
          </a>
          <a href="../pelanggan/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M2.5 20c0-3.5 3-6 6.5-6s6.5 2.5 6.5 6"/><circle cx="18" cy="9" r="2.3"/><path d="M15.5 14c2.8.2 5 2.3 5 5.4"/></svg>
            <span>Pelanggan</span>
          </a>
          <a href="../pemesanan/" class="active" aria-current="page">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 2h9l4 4v16H6z"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>
            <span>Pemesanan</span>
          </a>
          <a href="../pembayaran/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/></svg>
            <span>Pembayaran</span>
          </a>
          <a href="../laporan/">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
            <span>Laporan</span>
          </a>
      </nav>

      <a class="logout" href="../login/">↩ Logout</a>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <main class="main">
      <header class="topbar">
        <button type="button" class="hamburger" id="hamburger" aria-label="Buka menu navigasi" aria-controls="sidebar" aria-expanded="false">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
            <path d="M3 6h18M3 12h18M3 18h18" />
          </svg>
        </button>

        <form class="search" method="get" action="">
          <input id="searchbox" name="q" type="search" placeholder="Cari data" aria-label="Cari data" value="<?= htmlspecialchars($keyword) ?>">
        </form>

        <a class="who" href="../profil/" aria-label="Buka profil admin">
          <span class="who-info">
            <span class="name">Admin Kepri</span>
            <span class="role">Administrator</span>
          </span>
          <span class="avatar" aria-hidden="true">A</span>
        </a>
      </header>

      <div class="content" id="content" tabindex="-1">
      <div class="page-head">
        <h1>Pemesanan</h1>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th scope="col">ID Pemesanan</th>
              <th scope="col">ID Pelanggan</th>
              <th scope="col">Jenis Paket</th>
              <th scope="col">Tanggal Pemesanan</th>
              <th scope="col">Total Harga</th>
              <th scope="col">Jumlah Peserta</th>
              <th scope="col">Status Pemesanan</th>
              <th scope="col"><span class="sr-only">Aksi</span></th>
            </tr>
          </thead>
          <tbody>
            
            <?php if (empty($daftar_pemesanan)): ?>
              <tr>
                <td colspan="8" style="text-align:center; color:var(--sub);">Data pemesanan tidak ditemukan.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($daftar_pemesanan as $row): ?>
                <?php


                  $idPsn   = htmlspecialchars($row['id_pemesanan']);
                  $idPlg   = htmlspecialchars($row['id_pelanggan']);
                  $paket   = htmlspecialchars($row['jenis_paket'] ?? '-');
                  $tgl     = formatTanggalIndo($row['tanggal_pemesanan']);
                  $harga   = 'Rp' . number_format((int)$row['total_harga'], 0, ',', '.');
                  $peserta = (int)$row['jumlah_peserta'];
                  $status  = htmlspecialchars($row['status_pemesanan']);
                  $badge   = badgeStatusPemesanan($row['status_pemesanan']);
                ?>
                <tr>
                  <td><?= $idPsn ?></td>
                  <td><?= $idPlg ?></td>
                  <td><?= $paket ?></td>
                  <td><?= $tgl ?></td>
                  <td><?= $harga ?></td>
                  <td><?= $peserta ?></td>
                  <td><span class="badge <?= $badge ?>"><?= $status ?></span></td>
                  <td><a class="act" href="#ubah-status-<?= $idPsn ?>">Lihat</a></td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      </div>
    </main>
  </div>

  <?php foreach ($daftar_pemesanan as $row): ?>
    <?php
      $idPsn   = htmlspecialchars($row['id_pemesanan']);
      $peserta = (int)$row['jumlah_peserta'];
      $status  = $row['status_pemesanan'];
      $opsiStatus = ['Menunggu', 'Dikonfirmasi', 'Dibayar', 'Selesai'];
    ?>
    <div class="modal" id="ubah-status-<?= $idPsn ?>" role="presentation">
      <a class="modal-overlay" href="#" aria-label="Tutup form"></a>
      <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="ubah-status-<?= $idPsn ?>-title">
        <div class="modal-head">
          <h3 id="ubah-status-<?= $idPsn ?>-title">Ubah Status Pemesanan</h3>
          <a class="modal-close" href="#" aria-label="Tutup form">&times;</a>
        </div>
        <div class="modal-body">
          <form action="proses_ubah.php" method="post">
            <p class="form-sub">Mengubah <?= $idPsn ?></p>
            <div class="field">
              <label for="pm-<?= $idPsn ?>-id">ID Pemesanan</label>
              <input id="pm-<?= $idPsn ?>-id" name="id_pemesanan" value="<?= $idPsn ?>" readonly>
            </div>
            <div class="field">
              <label for="pm-<?= $idPsn ?>-peserta">Jumlah Peserta</label>
              <input id="pm-<?= $idPsn ?>-peserta" name="jumlah_peserta" type="number" min="1" value="<?= $peserta ?>" required>
            </div>
            <div class="radio-group">
              <span class="group-label">Status Pemesanan</span>
              <div class="radio-list">
                <?php foreach ($opsiStatus as $opsi): ?>
                  <label class="radio-row">
                    <input type="radio" name="status_pemesanan" value="<?= $opsi ?>" <?= ($status === $opsi) ? 'checked' : '' ?>>
                    <span><?= $opsi ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn-solid">Simpan Status</button>
              <a class="btn-outline" href="#">Batal</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>

  <script src="../nav.js"></script>
</body>

</html>