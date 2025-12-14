<?php
session_start();
include 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Ambil ID user
$user_id = $_SESSION['user_id'];

// Ambil data riwayat pemesanan dari database
$query = "SELECT b.*, m.nama_mobil FROM bookings b 
          JOIN mobil m ON b.mobil_id = m.id 
          WHERE b.user_id = $user_id 
          ORDER BY b.tgl_sewa DESC";
$result = $conn->query($query);

// DEBUGGING
if (!$result) {
    echo "<p style='color:red;'>Query Error: " . $conn->error . "</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Riwayat Pemesanan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }

        header {
            background: #2c3e50;
            color: white;
            padding: 1rem;
            text-align: center;
        }

        nav {
            margin-top: 0.5rem;
        }

        nav a {
            color: white;
            margin: 0 15px;
            text-decoration: none;
        }

        main {
            padding: 2rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
            background: white;
        }

        table,
        th,
        td {
            border: 1px solid #ccc;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #3498db;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }
    </style>
</head>

<body>
    <header>
        <h1>Riwayat Pemesanan</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="?logout=1">Logout (<?= htmlspecialchars($_SESSION['username']) ?>)</a>
        </nav>
    </header>

    <main>
        <h2>Riwayat Pemesanan Anda</h2>

        <?php if ($result->num_rows > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Nama Mobil</th>
                        <th>Tanggal Sewa</th>
                        <th>Lama Sewa (hari)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['nama_mobil']) ?></td>
                            <td><?= htmlspecialchars($row['tgl_sewa']) ?></td>
                            <td><?= htmlspecialchars($row['lama_sewa']) ?></td>
                            <td><?= htmlspecialchars($row['status']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Tidak ada riwayat pemesanan.</p>
        <?php endif; ?>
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