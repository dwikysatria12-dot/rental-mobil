<?php
include 'koneksi.php';

$booking_id      = intval($_POST['booking_id']);
$payment_method  = htmlspecialchars($_POST['payment_method']);
$status_pembayaran = 'Lunas';

// Cek apakah booking valid
$cek = $conn->query("SELECT * FROM bookings WHERE id = $booking_id");
if ($cek->num_rows === 0) {
    die("Booking tidak ditemukan.");
}

// Simpan ke tabel payments
$stmt = $conn->prepare("INSERT INTO payments (booking_id, metode_pembayaran, status, tgl_bayar) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iss", $booking_id, $payment_method, $status_pembayaran);
$stmt->execute();
$stmt->close();

echo "<script>alert('Pembayaran berhasil!'); window.location='index.php';</script>";
