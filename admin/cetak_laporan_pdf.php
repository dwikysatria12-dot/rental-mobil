<?php
session_start();
include '../koneksi.php';

// Proteksi admin
// if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] === TRUE) {
//     header("Location: laporan.php");
//     exit;
// }

require('../fpdf/fpdf.php');

$bulanSekarang = date('Y-m');
// var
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

// ================= PDF =================
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'LAPORAN RENTAL MOBIL PAMULANG',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Bulan: '.date('F Y'),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',11);
$pdf->Cell(80,8,'Total Mobil Terdaftar',1);
$pdf->Cell(0,8,$mobil['total_mobil'],1,1);

$pdf->Cell(80,8,'Total Stok Mobil',1);
$pdf->Cell(0,8,$mobil['total_stok'],1,1);

$pdf->Cell(80,8,'Sisa Stok',1);
$pdf->Cell(0,8,$sisaStok,1,1);

$pdf->Cell(80,8,'Stok Disewakan',1);
$pdf->Cell(0,8,$stokDisewakan,1,1);

$pdf->Cell(80,8,'Booking Masuk',1);
$pdf->Cell(0,8,$bookingMasuk,1,1);

$pdf->Cell(80,8,'Booking Keluar',1);
$pdf->Cell(0,8,$bookingKeluar,1,1);

$pdf->Cell(80,8,'Total Pendapatan',1);
$pdf->Cell(0,8,'Rp '.number_format($pendapatan,0,',','.'),1,1);

$pdf->Ln(10);
$pdf->Cell(0,8,'Dicetak pada: '.date('d-m-Y H:i'),0,1,'R');

$pdf->Output();
