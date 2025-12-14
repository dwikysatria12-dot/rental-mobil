<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>About Us - Rental Mobil Pamulang</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f4f8;
            color: #333;
        }

        header {
            background-color: #1e2a38;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 20px;
            padding: 0;
            margin: 10px 0 0;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav ul li a:hover {
            color: #2980b9;
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
        }

        .about h2 {
            font-size: 32px;
            margin-bottom: 20px;
            color: #1e2a38;
        }

        .about p,
        .about h3 {
            font-size: 16px;
            line-height: 1.7;
            color: #555;
        }

        .about h3 {
            margin-top: 30px;
            color: #1e2a38;
        }

        .about img {
            max-width: 100%;
            border-radius: 10px;
            margin: 20px 0;
        }

        .about ul {
            padding-left: 20px;
        }

        .about ul li {
            margin-bottom: 10px;
        }

        .timeline {
            position: relative;
            max-width: 800px;
            margin: 2rem auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: #2980b9;
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
        }

        .timeline-container {
            padding: 10px 40px;
            position: relative;
            width: 50%;
        }

        .timeline-container.left {
            left: 0;
        }

        .timeline-container.right {
            left: 50%;
        }

        .timeline-container::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background-color: #fff;
            border: 4px solid #2980b9;
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }

        .timeline-container.right::after {
            left: -10px;
        }

        .timeline-content {
            padding: 20px;
            background-color: #f7f9fc;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .footer {
            background-color: #1e2a38;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 60px;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 10px;
            }

            .timeline-container {
                width: 100%;
                left: 0 !important;
                padding-left: 30px;
                padding-right: 30px;
            }

            .timeline::after {
                left: 20px;
            }

            .timeline-container::after {
                left: 0;
            }
        }
    </style>
</head>

<body>
    <header>
        <h1> Rental Mobil Pamulang</h1>
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>

            </ul>
        </nav>
    </header>

    <section class="about">
        <div class="container">
            <h2>About Us</h2>
            <img src="images/mobil1.jpg" alt="Rental">
            <p>Selamat datang di Rental! Didirikan pada tahun 2010, kami telah berada di garis depan dalam industri
                persewaan mobil, memberikan layanan luar biasa dan kendaraan berkualitas tinggi kepada pelanggan kami.
                Perjalanan kami dimulai dengan tujuan sederhana: menjadikan persewaan mobil nyaman, terjangkau, dan
                menyenangkan bagi semua orang.</p>

            <h3>Misi Kami?</h3>
            <p>Misi kami adalah memberikan pengalaman sewa mobil yang lancar yang melebihi ekspektasi pelanggan kami...
            </p>

            <h3>Kenapa Memilih Kami?</h3>
            <ul>
                <li><strong>Armada yang Luas:</strong> Armada kami mencakup model-model terbaru, dirawat dengan cermat
                    demi keselamatan dan keandalan.</li>
                <li><strong>Harga Kompetitif:</strong> Nikmati harga terjangkau tanpa biaya tersembunyi atau kejutan.
                </li>
                <li><strong>Berfokus pada Pelanggan:</strong> Tim kami yang berdedikasi siap membantu Anda di setiap
                    langkah.</li>
                <li><strong>Kenyamanan:</strong> Pemesanan online yang mudah, ketentuan sewa yang fleksibel.</li>
            </ul>

            <h3>Tim Kami</h3>
            <p>Tim kami adalah tulang punggung Rental...</p>

            <h3>Keterlibatan Komunitas</h3>
            <p>Di Rental, kami percaya untuk memberikan kontribusi kembali kepada masyarakat...</p>

            <h3>Sejarah Kami</h3>
            <div class="timeline">
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h4>2010</h4>
                        <p>Didirikan pada tahun 2010 dengan armada minim tapi visi besar.</p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h4>2015</h4>
                        <p>Memperluas armada dan layanan, membuka cabang baru di seluruh kota.</p>
                    </div>
                </div>
                <div class="timeline-container left">
                    <div class="timeline-content">
                        <h4>2020</h4>
                        <p>Merayakan 10 tahun pelayanan dengan armada diperbarui dan layanan pelanggan yang
                            ditingkatkan.</p>
                    </div>
                </div>
                <div class="timeline-container right">
                    <div class="timeline-content">
                        <h4>2024</h4>
                        <p>Meluncurkan layanan premium baru dan sistem pemesanan online yang lebih baik.</p>
                    </div>
                </div>
            </div>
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