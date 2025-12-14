<?php
session_start();
include 'koneksi.php';

// Ambil data mobil dari database
$result = $conn->query("SELECT * FROM mobil WHERE stok > 0 ORDER BY nama_mobil ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_mobil = $_POST['nama_mobil'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    // Upload gambar
    $target_dir = "images/";
    $gambar = $_FILES['gambar']['name'];
    $target_file = $target_dir . basename($gambar);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Validasi upload gambar (format, size, dll)
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowed_types)) {
        echo "Format gambar tidak didukung.";
        exit;
    }

    if (move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file)) {
        // Simpan data ke database dengan nama file gambar
        $stmt = $conn->prepare("INSERT INTO mobil (nama_mobil, harga, stok, gambar) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $nama_mobil, $harga, $stok, $gambar);
        $stmt->execute();
        echo "Mobil berhasil ditambahkan.";
    } else {
        echo "Gagal mengupload gambar.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book Your Car - Rental Mobil KL6</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        * {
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
            border-bottom: 3px solid #ff6b6b;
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
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            padding: 20px;
        }

        .car-item {
            background: #fff;
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .car-item:hover {
            transform: translateY(-5px);
        }

        .car-image {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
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

        .footer {
            background: #2c3e50;
            color: white;
            text-align: center;
            padding: 1.5rem 0;
            margin-top: 60px;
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

</head>

<body>
    <header>
        <h1><i class="fas fa-car"></i> Rental Mobil Pamulang</h1>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="history.php"><i class="fas fa-history"></i> History</a></li>
                    <li><a href="?logout=1"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section id="featured-cars">
        <div class="container">
            <h2><i class="fas fa-star"></i> Koleksi Mobil Kami <i class="fas fa-star"></i></h2>
            <?php if ($result->num_rows > 0): ?>
                <div class="car-grid">
                    <?php $i = 0;
                    while ($row = $result->fetch_assoc()): ?>
                        <div class="car-item" style="--i: <?= $i++ ?>">
                            <img src="images/<?= htmlspecialchars($row['gambar']) ?>"
                                alt="<?= htmlspecialchars($row['nama_mobil']) ?>">
                            <h3><i class="fas fa-car-side"></i> <?= htmlspecialchars($row['nama_mobil']) ?></h3>
                            <p class="price"><i class="fas fa-money-bill-wave"></i> Rp.
                                <?= number_format($row['harga'], 0, ',', '.') ?>/Hari
                            </p>
                            <p class="stock"><i class="fas fa-check-circle"></i> Stok Tersedia: <?= (int) $row['stok'] ?> unit
                            </p>
                            <a href="booking.php?mobil_id=<?= urlencode($row['id']) ?>" class="btn">
                                <i class="fas fa-calendar-check"></i> Book Sekarang
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="no-cars">
                    <i class="fas fa-exclamation-triangle"
                        style="font-size: 3rem; color: #ff6b6b; margin-bottom: 20px;"></i>
                    <p>Maaf, tidak ada mobil tersedia saat ini.</p>
                    <p>Silakan coba lagi nanti atau hubungi customer service kami.</p>
                </div>
            <?php endif; ?>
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