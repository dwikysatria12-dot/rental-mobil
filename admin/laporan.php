<?php
// Koneksi database
session_start();
include '../koneksi.php';

// var_dump($_SESSION['role']);
// Total mobil dan stok available
$sql = "SELECT COUNT(*) AS total_mobil, SUM(stok) AS total_stok FROM mobil";
$mobilRes = $conn->query($sql);
$mobilData = $mobilRes->fetch_assoc();


// Total booking masuk per bulan (status Dikonfirmasi)
$bulanSekarang = date('Y-m');
$sql = "SELECT COUNT(*) AS total_masuk FROM bookings WHERE status='Dikonfirmasi' AND DATE_FORMAT(tgl_sewa, '%Y-%m') = '$bulanSekarang'";
$bookingMasukRes = $conn->query($sql);

if ($bookingMasukRes) {
  $bookingMasuk = $bookingMasukRes->fetch_assoc()['total_masuk'];
} else {
  // echo "Query error: " . $conn->error;
  $bookingMasuk = 0; // fallback value
}
// Total booking keluar per bulan (status Selesai atau Batal)
$sql = "SELECT COUNT(*) AS total_keluar FROM bookings WHERE status IN ('Selesai','Batal') AND DATE_FORMAT(tgl_sewa, '%Y-%m') = '$bulanSekarang'";
$bookingKeluarRes = $conn->query($sql);
if ($bookingKeluarRes) {
  $bookingKeluar = $bookingKeluarRes->fetch_assoc()['total_keluar'];
} else {
  // echo "Query error: " . $conn->error;
  $bookingKeluar = 0; // fallback value
}

// Total pendapatan dari booking yang selesai
$sql = "SELECT SUM(total) AS total_pendapatan FROM bookings WHERE status='Selesai' AND DATE_FORMAT(tgl_sewa, '%Y-%m') = '$bulanSekarang'";
$totalPendapatanRes = $conn->query($sql);

if ($totalPendapatanRes) {
  $totalPendapatan = $totalPendapatanRes->fetch_assoc()['total_pendapatan'];
} else {
  // echo "Query error: " . $conn->error;
  $totalPendapatan = 0; // fallback value
}

// Sisa stok dan stok yang disewakan
$sisaStok = $mobilData['total_stok'] - $bookingMasuk; // Sisa stok
$stokDisewakan = $bookingMasuk; // Stok yang disewakan
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Laporan - Admin</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafb;
      color: #374151;
      margin: 0;
      padding: 0;
    }

    header {
      background: #ffffff;
      padding: 1rem 2rem;
      border-bottom: 1px solid #e5e7eb;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 1.25rem;
      font-weight: bold;
      color: #1f2937;
    }

    nav a {
      color: #6b7280;
      text-decoration: none;
      margin-left: 1.5rem;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    nav a:hover {
      color: #4f46e5;
    }

    main {
      max-width: 900px;
      margin: 2rem auto;
      padding: 1rem;
    }

    h1 {
      font-size: 2rem;
      color: #1f2937;
      font-weight: 700;
      margin-bottom: 2rem;
      text-align: center;
    }

    .card {
      background: #ffffff;
      border-radius: 1rem;
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.1);
      padding: 2rem;
      margin-bottom: 1.5rem;
      color: #4f46e5;
      font-size: 1.25rem;
      font-weight: 600;
      text-align: center;
      transition: transform 0.2s ease;
    }

    .card:hover {
      transform: translateY(-4px);
      box-shadow: 0 6px 16px rgba(99, 102, 241, 0.2);
    }
  </style>
</head>

<body>
  <header>
    <div><i class="fas fa-car-side"></i> Laporan</div>
    <a class="btn-back" href="dashboard.php"><i class="fas fa-home"></i> Kembali ke Home</a>

  </header>
  <main>
  <h1>Laporan Bulan <?= date('F Y') ?></h1>
  <!-- Tombol Cetak -->
  <div style="text-align:center; margin-bottom:20px;">
    <a href="cetak_laporan_pdf.php"
       target="_blank"
       style="
          display:inline-block;
          padding:10px 18px;
          background:#4f46e5;
          color:white;
          text-decoration:none;
          border-radius:8px;
          font-weight:600;
          margin-right:10px;
       ">
       🖨 Cetak PDF
    </a>

    <a href="cetak_laporan_excel.php"
       style="
          display:inline-block;
          padding:10px 18px;
          background:#16a34a;
          color:white;
          text-decoration:none;
          border-radius:8px;
          font-weight:600;
       ">
       📊 Export Excel
    </a>
  </div>

  <table style="
      width:100%;
      border-collapse:collapse;
      background:#ffffff;
      box-shadow:0 4px 12px rgba(0,0,0,0.08);
      border-radius:12px;
      overflow:hidden;
    ">
    <thead>
      <tr style="background:#4f46e5; color:white;">
        <th style="padding:12px; text-align:left;">Keterangan</th>
        <th style="padding:12px; text-align:right;">Jumlah</th>
      </tr>
    </thead>

    <tbody>
      <tr>
        <td style="padding:12px;">Total Mobil Terdaftar</td>
        <td style="padding:12px; text-align:right;">
          <?= $mobilData['total_mobil'] ?>
        </td>
      </tr>

      <tr style="background:#f9fafb;">
        <td style="padding:12px;">Total Stok Mobil Tersedia</td>
        <td style="padding:12px; text-align:right;">
          <?= $mobilData['total_stok'] ?>
        </td>
      </tr>

      <tr>
        <td style="padding:12px;">Sisa Stok</td>
        <td style="padding:12px; text-align:right;">
          <?= $sisaStok ?>
        </td>
      </tr>

      <tr style="background:#f9fafb;">
        <td style="padding:12px;">Stok yang Disewakan</td>
        <td style="padding:12px; text-align:right;">
          <?= $stokDisewakan ?>
        </td>
      </tr>

      <tr>
        <td style="padding:12px;">Booking Masuk Bulan Ini</td>
        <td style="padding:12px; text-align:right;">
          <?= $bookingMasuk ?>
        </td>
      </tr>

      <tr style="background:#f9fafb;">
        <td style="padding:12px;">Booking Keluar Bulan Ini</td>
        <td style="padding:12px; text-align:right;">
          <?= $bookingKeluar ?>
        </td>
      </tr>

      <tr>
        <td style="padding:12px; font-weight:600;">Total Pendapatan Bulan Ini</td>
        <td style="padding:12px; text-align:right; font-weight:600;">
          Rp <?= number_format($totalPendapatan, 2, ',', '.') ?>
        </td>
      </tr>
    </tbody>
  </table>
</main>

  <!-- Teks berjalan -->
  <div
    style="background: #e0e7ff; overflow: hidden; white-space: nowrap; text-align: center; font-size: 0.85rem; color: #4338ca; font-weight: 600; padding: 0.5rem 0;">
    <div style="display: inline-block; animation: marquee 20s linear infinite;">
      &copy; 2025 Rental Mobil Pamulang - Dwiky All rights reserved.
    </div>
  </div>

  <style>
    @keyframes marquee {
      0% {
        transform: translateX(100%);
      }

      100% {
        transform: translateX(-100%);
      }
    }
  </style>
</body>

</html>

</body>

</html>