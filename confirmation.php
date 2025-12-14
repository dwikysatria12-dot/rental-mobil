<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    die("Anda belum login. Silakan login terlebih dahulu.");
}

// Validasi apakah form dikirim dari booking
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: search.php");
    exit;
}

// Ambil data dari form
$car_type = htmlspecialchars($_POST['car_type']);
$rental_date = htmlspecialchars($_POST['tgl_sewa']);
$return_date = htmlspecialchars($_POST['lama_sewa']);
$price_per_day = intval($_POST['price']);
$nama_pelanggan = htmlspecialchars($_POST['nama_pelanggan']);
$nomor_telepon = htmlspecialchars($_POST['nomor_telepon']);

// Hitung jumlah hari sewa
$start = new DateTime($rental_date);
$end = new DateTime($return_date);
$days = $start->diff($end)->days;

if ($days < 1) {
    $error = "Minimal sewa adalah 1 hari.";
    $total_price = 0;
} else {
    $total_price = $price_per_day * $days;
}

// Ambil informasi mobil dari database
$stmt = $conn->prepare("SELECT * FROM mobil WHERE nama_mobil = ?");
$stmt->bind_param("s", $car_type);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

if (!$car) {
    $error = "Data mobil tidak ditemukan.";
}

if (!isset($error)) {
    $mobil_id = $car['id'];

    // Cek apakah booking ganda (untuk mobil & tanggal yang sama)
    $check_stmt = $conn->prepare("SELECT id FROM bookings WHERE mobil_id = ? AND nama_pelanggan = ? AND nomor_telepon = ? AND tgl_sewa = ?");
    $check_stmt->bind_param("isss", $mobil_id, $nama_pelanggan, $nomor_telepon, $rental_date);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Anda sudah melakukan booking untuk mobil dan tanggal tersebut.";
    } else {
        // Simpan data booking
        $insert_stmt = $conn->prepare("INSERT INTO bookings (user_id, mobil_id, nama_pelanggan, nomor_telepon, tgl_sewa, lama_sewa, total) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert_stmt->bind_param("iisssid", $user_id, $mobil_id, $nama_pelanggan, $nomor_telepon, $rental_date, $days, $total_price);

        if (!$insert_stmt->execute()) {
            $error = "Gagal menyimpan data booking: " . $insert_stmt->error;
        } else {
            // Kurangi stok mobil
            $conn->query("UPDATE mobil SET stok = stok - 1 WHERE id = $mobil_id");
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Booking - Rental Mobil KL6</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        <style>body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            color: #333;
        }

        header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem 0;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 800px;
            margin: 2rem auto;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
        }

        h2 {
            margin-bottom: 1.5rem;
            font-size: 1.6rem;
            color: #2c3e50;
            text-align: center;
        }

        .car-item img {
            width: 100%;
            max-width: 400px;
            display: block;
            margin: 0 auto 1rem;
            border-radius: 8px;
        }

        .car-item h3 {
            text-align: center;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            color: #34495e;
        }

        .car-item p {
            margin: 0.4rem 0;
            font-size: 0.95rem;
        }

        .total-price {
            margin-top: 1rem;
            font-weight: bold;
            color: #e74c3c;
            font-size: 1.1rem;
        }

        .payment-section {
            margin-top: 2rem;
        }

        .payment-section h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        select {
            width: 100%;
            padding: 0.5rem;
            font-size: 1rem;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn {
            background-color: #3498db;
            color: white;
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
            margin-right: 0.5rem;
            margin-top: 1rem;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background-color: #2980b9;
        }

        .btn-secondary {
            background-color: #7f8c8d;
        }

        .btn-secondary:hover {
            background-color: #636e72;
        }

        .error {
            background: #ffe6e6;
            color: #c0392b;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        footer {
            text-align: center;
            padding: 1.2rem;
            font-size: 0.9rem;
            background-color: #2c3e50;
            color: white;
            margin-top: 3rem;
        }

        @media (max-width: 600px) {
            .container {
                padding: 1.2rem;
            }

            .btn {
                width: 100%;
                margin-top: 0.8rem;
            }

            .car-item img {
                max-width: 100%;
            }
        }
    </style>

</head>

<body>
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <header>
        <h1><i class="fas fa-car"></i>Rental Mobil Pamulang</h1>
    </header>

    <section id="confirmation">
        <div class="container">
            <h2><i class="fas fa-check-circle"></i> Konfirmasi Pemesanan</h2>

            <?php if (isset($error)): ?>
                <div class="error">
                    <i class="fas fa-exclamation-triangle"></i> <?= htmlspecialchars($error) ?>
                </div>
            <?php elseif ($car): ?>
                <div class="car-item">
                    <img src="images/<?= htmlspecialchars($car['gambar']) ?>"
                        alt="<?= htmlspecialchars($car['nama_mobil']) ?>">
                    <h3><i class="fas fa-car"></i> <?= htmlspecialchars($car['nama_mobil']) ?></h3>
                    <p><i class="fas fa-user"></i> <strong>Nama Pelanggan:</strong> <?= htmlspecialchars($nama_pelanggan) ?>
                    </p>
                    <p><i class="fas fa-phone"></i> <strong>Nomor Telepon:</strong> <?= htmlspecialchars($nomor_telepon) ?>
                    </p>
                    <p><i class="fas fa-calendar-alt"></i> <strong>Tanggal Sewa:</strong> <?= $rental_date ?></p>
                    <p><i class="fas fa-calendar-times"></i> <strong>Tanggal Pengembalian:</strong> <?= $return_date ?></p>
                    <p><i class="fas fa-clock"></i> <strong>Total Hari:</strong> <?= $days ?> hari</p>
                    <div class="total-price">
                        <i class="fas fa-money-bill-wave"></i> Total Harga:
                        Rp<?= number_format($total_price, 0, ',', '.') ?>
                    </div>
                </div>

                <div class="payment-section">
                    <h3><i class="fas fa-credit-card"></i> Pilih Metode Pembayaran</h3>
                    <form action="payment.php" method="POST">
                        <div class="form-group">
                            <label for="payment_method"><i class="fas fa-wallet"></i> Metode Pembayaran:</label>
                            <select name="payment_method" id="payment_method" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="cash"><i class="fas fa-money-bill"></i> Cash</option>
                                <option value="transfer"><i class="fas fa-university"></i> Transfer Bank</option>
                                <option value="qris"><i class="fas fa-qrcode"></i> QRIS</option>
                            </select>
                        </div>
                        <input type="hidden" name="mobil_type" value="<?= htmlspecialchars($car_type) ?>">
                        <input type="hidden" name="tgl_sewa" value="<?= $rental_date ?>">
                        <input type="hidden" name="lama_sewa" value="<?= $return_date ?>">
                        <input type="hidden" name="total" value="<?= $total_price ?>">
                        <input type="hidden" name="mobil_id" value="<?= $car['id'] ?>">
                        <button type="submit" class="btn">
                            <i class="fas fa-arrow-right"></i> Lanjut ke Pembayaran
                        </button>
                    </form>
                </div>
            <?php else: ?>
                <div class="error">
                    <i class="fas fa-exclamation-triangle"></i> Data mobil tidak ditemukan.
                </div>
            <?php endif; ?>

            <a href="search.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali Cari Mobil
            </a>
        </div>
    </section>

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