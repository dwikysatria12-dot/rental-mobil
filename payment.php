<?php
function formatRupiah($number){
    return "Rp" . number_format($number, 0, ',', '.');
}

// Ambil data POST yang sudah kamu punya
$car_type = htmlspecialchars($_POST['mobil_type']);
$rental_date = htmlspecialchars($_POST['tgl_sewa']);
$return_date = htmlspecialchars($_POST['lama_sewa']);
$total_price = htmlspecialchars($_POST['total']);
$payment_method = htmlspecialchars($_POST['payment_method']);

// Asumsi: kamu sudah punya booking_id yang terkait dengan pembayaran ini.
// Kalau belum, kamu bisa menyesuaikan dengan cara mendapatkan booking_id (misalnya dari session atau input form)
$booking_id = intval($_POST['booking_id'] ?? 0); // contoh ambil booking_id dari form, wajib ada

if ($booking_id > 0) {
    // Simpan pembayaran ke DB
    $status_pembayaran = 'Lunas'; // langsung dianggap lunas walaupun jumlah bayar berapa saja
    
    // Insert data pembayaran, contoh struktur tabel payments minimal: id, booking_id, metode, status, tgl_bayar
    $stmt = $conn->prepare("INSERT INTO payments (booking_id, metode_pembayaran, status, tgl_bayar) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iss", $booking_id, $payment_method, $status_pembayaran);
    $stmt->execute();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Payment - Rental Mobil Pamulang</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
       {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Roboto', sans-serif;
        background: #f4f4f4;
        color: #333;
    }

    header {
        background: #2c3e50;
        color: white;
        padding: 20px 0;
        text-align: center;
        position: sticky;
        top: 0;
        z-index: 1000;
        border-bottom: 3px solid #2c3e50;
    }

    header h1 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    nav ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        justify-content: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    nav a {
        color: #fff;
        text-decoration: none;
        font-weight: bold;
        padding: 10px 20px;
        border-radius: 5px;
        transition: background 0.3s;
    }

    nav a:hover {
        background: #2980b9;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 40px 20px;
    }

    h2 {
        text-align: center;
        font-size: 2rem;
        margin-bottom: 40px;
        color: #2c3e50;
    }

    .car-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 30px;
    }

    .car-item {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 10px;
        overflow: hidden;
        text-align: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: transform 0.3s;
    }

    .car-item:hover {
        transform: translateY(-5px);
    }

    .car-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .car-item h3 {
        font-size: 1.3rem;
        margin: 15px 0 5px;
        color: #333;
    }

    .car-item p {
        margin: 5px 0;
        font-size: 1rem;
        color: #666;
    }

    .car-item .price {
        color: #e67e22;
        font-weight: bold;
    }

    .car-item .stock {
        color: #27ae60;
        font-weight: bold;
    }

    .btn {
        display: inline-block;
        margin: 15px 0 20px;
        padding: 10px 20px;
        background: #2980b9;
        color: white;
        border-radius: 30px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }

    .btn:hover {
        background: #2c3e50;
    }

    .no-cars {
        background: #fff;
        border: 1px solid #ddd;
        padding: 40px;
        text-align: center;
        border-radius: 10px;
        color: #777;
    }

    footer {
        background: #2c3e50;
        color: white;
        text-align: center;
        padding: 20px 0;
        margin-top: 60px;
        border-top: 3px solid #2c3e50;
    }

    @media (max-width: 768px) {
        nav ul {
            flex-direction: column;
            gap: 10px;
        }

        h2 {
            font-size: 1.5rem;
        }
    }
    </style>
    <script>
        alert("Selamat, Anda telah membooking mobil kami.");
    </script>
</head>
<body>
    <header>
        <h1>Rental Mobil Pamulang</h1>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            </ul>
        </nav>
    </header>

    <section id="payment">
        <div class="container">
            <h2>Detail Pembayaran</h2>
            <div class="payment-details">
                <h3><i class="fas fa-file-invoice"></i> Informasi Pemesanan</h3>
                <p><strong>Tipe Mobil:</strong> <?= $car_type ?></p>
                <p><strong>Tanggal Sewa:</strong> <?= $rental_date ?></p>
                <p><strong>Tanggal Pengembalian:</strong> <?= $return_date ?></p>
                <p><strong>Total Harga:</strong> <?= formatRupiah($total_price) ?></p>
                <p><strong>Metode Pembayaran:</strong> <?= strtoupper($payment_method) ?></p>
            </div>

            <div class="payment-method-info">
                <?php if ($payment_method === 'cash'): ?>
                    <p>Silakan lakukan pembayaran secara langsung saat pengambilan mobil.</p>

                <?php elseif ($payment_method === 'transfer'): ?>
                    <p>Silakan transfer ke rekening berikut:</p>
                    <p><strong>Bank BCA</strong></p>
                    <p><strong>No. Rekening:</strong> 1064114444</p>
                    <p><strong>Atas Nama:</strong> PT. Rental Mobil</p>

                <?php elseif ($payment_method === 'qris'): ?>
                    <p>Silakan scan QRIS berikut untuk melakukan pembayaran:</p>
                    <img src="images/qris1.jpg" alt="QRIS Code" class="qr-img">
                <?php else: ?>
                    <p>Metode pembayaran tidak dikenali.</p>
                <?php endif; ?>
            </div>
            

            <a href="index.php" class="btn"><i class="fas fa-home"></i> Kembali ke Beranda</a>
        </div>
    </section>
    


      <!-- Teks berjalan -->
  <div style="background: #e0e7ff; overflow: hidden; white-space: nowrap; text-align: center; font-size: 0.85rem; color: #4338ca; font-weight: 600; padding: 0.5rem 0;">
    <div style="display: inline-block; animation: marquee 20s linear infinite;">
      &copy; 2025 Rental Mobil Pamulang - Dwiky All rights reserved.
    </div>
  </div>

  <style>
    @keyframes marquee {
      0%   { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }
  </style>
</body>
</html>

</body>
</html>

