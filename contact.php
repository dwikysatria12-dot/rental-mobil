<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Contact Us - Rental Mobil Pamulang</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f4f4f4;
        }

        header {
            background-color: #2c3e50;
            padding: 20px 0;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            z-index: 999;
        }

        .header-container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #fff;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        nav ul li a:hover {
            color: #2980b9;
        }

        .contact-section {
            padding: 120px 20px 60px;
            background-color: #ecf0f1;
            text-align: center;
        }

        .contact-section h2 {
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 1rem;
        }

        .contact-section p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 2rem;
        }

        .contact-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 2rem;
            max-width: 1000px;
            margin: auto;
        }

        .contact-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            width: 280px;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-card i {
            font-size: 2rem;
            color: #2980b9;
            margin-bottom: 1rem;
        }

        .contact-card h3 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }

        .contact-card p,
        .contact-card li {
            font-size: 0.95rem;
            color: #555;
            margin: 0.4rem 0;
        }

        .contact-card ul {
            list-style: none;
            padding: 0;
        }

        .contact-card a {
            color: #2980b9;
            text-decoration: none;
        }

        .contact-card a:hover {
            color: #2c3e50;
        }

        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 1rem 0;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            nav ul {
                flex-direction: column;
                gap: 10px;
                align-items: center;
            }

            .header-container {
                flex-direction: column;
                align-items: center;
            }

            .contact-grid {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="header-container">
            <div class="logo">Rental Mobil Pamulang</div>
            <nav>
                <ul>
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="contact-section">
        <h2>Hubungi Kami</h2>
        <p>Silakan hubungi kami melalui informasi berikut ini jika Anda memiliki pertanyaan atau butuh bantuan.</p>

        <div class="contact-grid">
            <div class="contact-card">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Alamat</h3>
                <p>Jl. Bintaro Utama No.3A,<br>Tangerang Selatan, 15456</p>
            </div>

            <div class="contact-card">
                <i class="fas fa-phone-alt"></i>
                <h3>Telepon</h3>
                <p>0857-7264-0049</p>
                <p>Senin - Jumat: 9:00 - 18:00</p>
                <p>Sabtu: 10:00 - 16:00</p>
            </div>

            <div class="contact-card">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>
                <p><a href="mailto:rental@gmail.com">rentalmobil@gmail.com</a></p>
            </div>

            <div class="contact-card">
                <i class="fas fa-share-alt"></i>
                <h3>Sosial Media</h3>
                <ul>
                    <li><a href="https://facebook.com/Rental" target="_blank"><i class="fab fa-facebook-f"></i>
                            Facebook</a></li>
                    <li><a href="https://instagram.com/Rental" target="_blank"><i class="fab fa-instagram"></i>
                            Instagram</a></li>
                </ul>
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