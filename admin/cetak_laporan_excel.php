<?php
session_start();
include '../koneksi.php';

// Proteksi admin
// if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
//     header("Location: laporan.php");
//     exit;
// }

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Rental_".date('Y-m').".xls");

$bulanSekarang = date('Y-m');

// Ambil data laporan
$mobil = $conn->query("SELECT COUNT(*) AS total_mobil, SUM(stok) AS total_stok FROM mobil")->fetch_assoc();

$bookingMasuk = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings 
     WHERE status='Dikonfirmasi' 
     AND DATE_FORMAT(tgl_sewa,'%Y-%m')='$bulanSekarang'"
)->fetch_assoc()['total'];

$bookingKeluar = $conn->query(
    "SELECT COUNT(*) AS total FROM bookings 
     WHERE status IN ('Selesai','Batal') 
     AND DATE_FORMAT(tgl_sewa,'%Y-%m')='$bulanSekarang'"
)->fetch_assoc()['total'];

$pendapatan = $conn->query(
    "SELECT SUM(total) AS total FROM bookings 
     WHERE status='Selesai' 
     AND DATE_FORMAT(tgl_sewa,'%Y-%m')='$bulanSekarang'"
)->fetch_assoc()['total'];

// Hitung stok
$sisaStok = $mobil['total_stok'] - $bookingMasuk;
$stokDisewakan = $bookingMasuk;
?>

<table border="1">
    <tr>
        <th colspan="2">LAPORAN RENTAL MOBIL PAMULANG</th>
    </tr>
    <tr>
        <th colspan="2">Bulan <?= date('F Y') ?></th>
    </tr>
    <tr><td>Total Mobil Terdaftar</td><td><?= $mobil['total_mobil'] ?></td></tr>
    <tr><td>Total Stok Mobil</td><td><?= $mobil['total_stok'] ?></td></tr>
    <tr><td>Sisa Stok</td><td><?= $sisaStok ?></td></tr>
    <tr><td>Stok Disewakan</td><td><?= $stokDisewakan ?></td></tr>
    <tr><td>Booking Masuk</td><td><?= $bookingMasuk ?></td></tr>
    <tr><td>Booking Keluar</td><td><?= $bookingKeluar ?></td></tr>
    <tr><td>Total Pendapatan</td><td>Rp <?= number_format($pendapatan,0,',','.') ?></td></tr>
</table>
