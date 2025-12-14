<?php
session_start();
include 'koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    $mobil_id = isset($_GET['mobil_id']) ? intval($_GET['mobil_id']) : 0;
    $redirect_url = 'booking.php?mobil_id=' . $mobil_id;
    header('Location: login.php?redirect=' . urlencode($redirect_url));
    exit;
}

$mobil_id = isset($_GET['mobil_id']) ? intval($_GET['mobil_id']) : 0;
if ($mobil_id <= 0) {
    die("Invalid car id");
}

$stmt = $conn->prepare("SELECT * FROM mobil WHERE id = ?");
$stmt->bind_param("i", $mobil_id);
$stmt->execute();
$result = $stmt->get_result();
$car = $result->fetch_assoc();

if (!$car) {
    die("Mobil tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Booking - Rental Mobil Pamulang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f0f4ff, #ffffff);
            color: #333;
        }

        header {
            background-color: #1e3a8a;
            padding: 20px;
            color: #fff;
        }

        header h1 {
            font-size: 24px;
        }

        nav ul {
            list-style: none;
            margin-top: 10px;
            display: flex;
            gap: 20px;
        }

        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
        }

        nav ul li a:hover {
            text-decoration: underline;
        }

        .booking-container {
            max-width: 1000px;
            margin: 40px auto;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .booking-container h2 {
            text-align: center;
            font-size: 28px;
            color: #1e3a8a;
            margin-bottom: 30px;
        }

        .car-info {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .car-info img {
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .car-details {
            flex: 1;
        }

        .car-details h3 {
            color: #1e40af;
            margin-bottom: 10px;
        }

        .car-details p {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .car-details .price-tag {
            font-weight: bold;
            color: #2563eb;
        }

        form label {
            display: block;
            margin-top: 16px;
            font-weight: 600;
            color: #1e3a8a;
        }

        form input[type="text"],
        form input[type="tel"],
        form input[type="date"] {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #f9fafb;
        }

        form button {
            margin-top: 30px;
            width: 100%;
            background-color: #2563eb;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        form button:hover {
            background-color: #1d4ed8;
        }

        footer {
            background-color: #1e3a8a;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }

        @media (max-width: 768px) {
            .car-info {
                flex-direction: column;
                align-items: center;
            }

            .car-info img {
                width: 100%;
            }
        }
    </style>
    <script>
        function validateDates() {
            const start = new Date(document.getElementById('tgl_sewa').value);
            const end = new Date(document.getElementById('lama_sewa').value);
            if (end < start) {
                alert("Tanggal selesai tidak boleh lebih awal dari tanggal mulai.");
                return false;
            }
            return true;
        }
    </script>
</head>

<body>
    <header>
        <h1><i class="fas fa-car"></i> Rental Mobil Pamulang</h1>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="?logout=1"><i class="fas fa-sign-out-alt"></i> Logout
                        (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a></li>
            </ul>
        </nav>
    </header>

    <div class="booking-container">
        <h2><i class="fas fa-calendar-check"></i> Booking Mobil</h2>
        <div class="car-info">
            <img src="images/<?php echo htmlspecialchars($car['gambar']); ?>"
                alt="<?php echo htmlspecialchars($car['nama_mobil']); ?>">
            <div class="car-details">
                <h3><?php echo htmlspecialchars($car['nama_mobil']); ?></h3>
                <p>Harga: <span class="price-tag">Rp
                        <?php echo number_format($car['harga'], 0, ',', '.'); ?>/Hari</span></p>
            </div>
        </div>

        <form method="POST" action="confirmation.php" onsubmit="return validateDates();">
            <input type="hidden" name="car_id" value="<?php echo htmlspecialchars($car['id']); ?>">
            <input type="hidden" name="car_type" value="<?php echo htmlspecialchars($car['nama_mobil']); ?>">
            <input type="hidden" name="price" value="<?php echo (int) $car['harga']; ?>">
            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($_SESSION['user_id']); ?>">

            <label for="nama_pelanggan"><i class="fas fa-user"></i> Nama Pelanggan</label>
            <input type="text" id="nama_pelanggan" name="nama_pelanggan" required>

            <label for="nomor_telepon"><i class="fas fa-phone"></i> Nomor Telepon</label>
            <input type="tel" id="nomor_telepon" name="nomor_telepon" required>

            <label for="tgl_sewa"><i class="fas fa-calendar-alt"></i> Tanggal Mulai Sewa</label>
            <input type="date" id="tgl_sewa" name="tgl_sewa" required>

            <label for="lama_sewa"><i class="fas fa-calendar-times"></i> Tanggal Selesai Sewa</label>
            <input type="date" id="lama_sewa" name="lama_sewa" required>

            <button type="submit"><i class="fas fa-paper-plane"></i> Book Now</button>
        </form>
    </div>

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