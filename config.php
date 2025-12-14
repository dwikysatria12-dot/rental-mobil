<?php
// config.php - koneksi database dan fungsi umum

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "program_rental";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

function formatRupiah($number){
    return "Rp" . number_format($number, 0, ',', '.');
}

function sendPaymentNotification($bookingId, $customerName, $carType, $totalPrice, $paymentMethod) {
    $to = "dwikysatria12@gmail.com.com"; // ganti dengan email adminmu
    $subject = "Notifikasi Pembayaran Baru - Booking ID: $bookingId";
    
    $message = "Halo Admin,\n\n";
    $message .= "Ada pembayaran baru masuk dengan detail berikut:\n";
    $message .= "Booking ID: $bookingId\n";
    $message .= "Nama Pelanggan: $customerName\n";
    $message .= "Tipe Mobil: $carType\n";
    $message .= "Total Bayar: " . formatRupiah($totalPrice) . "\n";
    $message .= "Metode Pembayaran: " . strtoupper($paymentMethod) . "\n\n";
    $message .= "Silakan cek sistem untuk informasi lebih lanjut.\n\n";
    $message .= "Terima kasih.";
    
    $headers = "From: noreply@wikayrental.com\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    mail($to, $subject, $message, $headers);
}
