<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Services - Rental Mobil Pamulang</title>
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9f9f9;
            color: #222;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            background-color: #2c3e50;
            color: white;
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        header h1 {
            margin: 0;
            text-align: center;
            font-size: 2rem;
        }

        nav ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin: 0.5rem 0 0;
        }

        nav ul li {
            margin: 0 12px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #2980b9;
        }

        .services {
            background-color: rgb(252, 252, 252);
            padding: 3rem 0 5rem;
            color: #333;
        }

        .services h2 {
            text-align: center;
            color: #2c3e50;
            text-transform: uppercase;
            position: relative;
            font-size: 2rem;
        }

        .services h2:after {
            content: "";
            display: block;
            width: 60px;
            height: 3px;
            background-color: #2980b9;
            margin: 1rem auto;
        }

        .services p {
            max-width: 700px;
            margin: 0 auto 2rem;
            font-size: 1.05rem;
            color: #444;
            text-align: center;
        }

        .service-list {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
        }

        .service-item {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 12px;
            padding: 1.5rem;
            width: 100%;
            max-width: 340px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .service-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .service-item h3 {
            color: #2980b9;
            margin-top: 0;
            margin-bottom: 0.75rem;
            font-size: 1.3rem;
        }

        .service-item p {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.5;
        }

        .service-item::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background-color: rgb(233, 236, 235);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .service-item:hover::before {
            transform: scaleX(1);
        }

        .footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem 0;
            font-size: 0.9rem;
            margin-top: 2rem;
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <h1> Rental Mobil Pamulang</h1>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home icon"></i>Home</a></li>
                    <li><a href="services.php"><i class="fas fa-concierge-bell icon"></i>Services</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="services">
        <div class="container">
            <h2>Pelayanan Kami</h2>
            <p>Di Rental Mobil Pamulang , kami menawarkan rangkaian lengkap layanan penyewaan mobil yang disesuaikan untuk
                memenuhi kebutuhan Anda. Baik Anda mencari persewaan jangka pendek atau perjalanan mewah, kami siap
                membantu Anda.</p>

            <div class="service-list">
                <div class="service-item">
                    <h3>Sewa Jangka Pendek</h3>
                    <p>Butuh mobil untuk sehari atau seminggu? Opsi sewa jangka pendek kami sempurna untuk liburan,
                        perjalanan bisnis, atau kebutuhan jangka pendek apa pun. Pilih dari berbagai kendaraan sesuai
                        kebutuhan Anda.
                    </p>
                </div>
                <div class="service-item">
                    <h3>Sewa Jangka Panjang</h3>
                    <p>Jika Anda membutuhkan mobil untuk satu bulan atau lebih, paket sewa jangka panjang kami
                        menawarkan harga yang bersaing dan persyaratan yang fleksibel. Ideal untuk masa inap jangka
                        panjang, tugas kerja sementara, atau perjalanan jangka panjang.</p>
                </div>
                <div class="service-item">
                    <h3>Penyewaan Mobil Mewah</h3>
                    <p>Rasakan kenyamanan dan gaya terbaik dengan persewaan mobil mewah kami. Sempurna untuk acara
                        khusus, acara bisnis, atau sekadar menikmati pengalaman berkendara premium. Armada mewah kami
                        mencakup model terbaru dari merek ternama.</p>
                </div>
                <div class="service-item">
                    <h3>Penyewaan Perusahaan</h3>
                    <p>Layanan persewaan korporat kami melayani bisnis dari semua ukuran. Nikmati tarif khusus,
                        pengelolaan akun khusus, dan armada kendaraan untuk memenuhi kebutuhan transportasi perusahaan
                        Anda. Kami menawarkan opsi penagihan yang fleksibel dan proses penyewaan yang efisien.</p>
                </div>
                <div class="service-item">
                    <h3>Transfer Bandara</h3>
                    <p>Mulailah perjalanan Anda tanpa stres dengan layanan transfer bandara kami yang andal. Pengemudi
                        profesional kami akan menemui Anda di bandara dan memastikan perjalanan yang lancar dan nyaman
                        ke tujuan Anda. Kami memantau jadwal penerbangan untuk mengakomodasi penundaan.</p>
                </div>
                <div class="service-item">
                    <h3>Layanan Sopir</h3>
                    <p>Nikmati kemudahan memiliki pengemudi profesional yang siap melayani Anda. Layanan sopir kami
                        sempurna untuk acara perusahaan, tur kota, atau acara apa pun di mana Anda memilih untuk tidak
                        mengemudi. Duduk, santai, dan biarkan kami yang mengemudikannya.
                    </p>
                </div>
                <div class="service-item">
                    <h3>Penyewaan Kendaraan</h3>
                    <p>Bagi mereka yang membutuhkan kendaraan tanpa komitmen kepemilikan, pilihan sewa kami memberikan
                        solusi yang fleksibel dan hemat biaya. Pilih dari beragam kendaraan baru dan terawat. Rencana
                        sewa kami mencakup pemeliharaan dan bantuan pinggir jalan.</p>
                </div>
                <div class="service-item">
                    <h3>Paket Khusus</h3>
                    <p>Kami menawarkan paket sewa khusus untuk pernikahan, perjalanan darat, dan acara lainnya. Hubungi
                        kami untuk mempelajari lebih lanjut tentang paket khusus kami yang dapat membuat acara Anda
                        berkesan. Tim kami akan bekerja sama dengan Anda untuk membuat rencana khusus yang sesuai dengan
                        kebutuhan Anda.</p>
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