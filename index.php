<?php
session_start();
include 'koneksi.php';

// Proses logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Rental Mobil Pamulang</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, sans-serif;

            /* BACKGROUND MOBIL */
            background: 
                linear-gradient(rgba(212, 212, 212, 0.5), rgba(192, 192, 192, 0.47)),
                url("images/mobil1.jpg");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;

            display: flex;
            flex-direction: column;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
        }

        header {
            background: rgba(44, 62, 80, 0.95);
            color: white;
            padding: 1rem 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            box-shadow: 0 2px 8px rgba(0,0,0,0.4);
        }

        header h1 {
            text-align: center;
            font-size: 2rem;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        nav ul li {
            margin: 5px 10px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            background: rgba(255,255,255,0.2);
        }

        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding-top: 140px;
        }

        .welcome-message,
        .login-prompt {
            background: rgba(255,255,255,0.95);
            border-radius: 12px;
            padding: 30px;
            text-align: center;
            max-width: 600px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
            position: fixed;
    right: 30px;
    bottom: 30px;

    max-width: 420px;
    z-index: 999;
        }

        .btn {
            display: inline-block;
            margin: 10px;
            padding: 10px 25px;
            background: #2980b9;
            color: white;
            border-radius: 30px;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1c5980;
        }

        footer {
            background: rgba(44, 62, 80, 0.95);
            color: white;
            text-align: center;
            padding: 15px;
        }
    </style>
</head>


<body>
    <header>
        <div class="container">
            <h1> Rental Mobil Pamulang</h1>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                    <li><a href="services.php"><i class="fas fa-concierge-bell"></i> Services</a></li>
                    <li><a href="testimonials.php"><i class="fas fa-comments"></i> Testimonials</a></li>
                    <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="?logout=1"><i class="fas fa-sign-out-alt"></i> Logout
                                (<?php echo $_SESSION['username']; ?>)</a></li>
                    <?php else: ?>
                        <li><a href="login.php"><i class="fas fa-sign-in-alt"></i> Login Member</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <?php if (isset($_SESSION['user_id'])): ?>
            <div class="welcome-message">

                <h2>🎉 Selamat Datang, <?php echo $_SESSION['username']; ?>!</h2>
                <p>Anda telah berhasil login ke sistem Rental Mobil Pamulang</p>
                <a href="search.php" class="btn">🚗 Cari Mobil Sekarang</a>
                <a href="history.php" class="btn">📋 Lihat Riwayat Pemesanan</a>
            </div>
        <?php else: ?>
            <div class="login-prompt">
                <h2>🚀 Selamat Datang di Rental Mobil Pamulang</h2>
                <p>Silakan login untuk mengakses layanan rental mobil terbaik kami</p>
                <a href="search.php" class="btn">🔍 Lihat Mobil Tersedia</a>
            </div>
        <?php endif; ?>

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