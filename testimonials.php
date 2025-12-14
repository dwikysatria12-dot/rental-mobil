<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Testimonials - Rental Mobil Pamulang</title>
  <link rel="stylesheet" href="styles.css">
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
    }

    .container {
      width: 80%;
      margin: 0 auto;
      max-width: 1200px;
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
      font-weight: 700;
    }

    nav ul {
      list-style: none;
      padding: 0;
      display: flex;
      justify-content: center;
      margin: 0;
    }

    nav ul li {
      margin: 0 15px;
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

    .testimonials {
      background-color: rgb(255, 255, 255);
      padding: 2.5rem 0;
    }

    .testimonials h2 {
      text-align: center;
      color: #2980b9;
      text-transform: uppercase;
      margin-bottom: 0.5rem;
      font-size: 2rem;
    }

    .testimonials p {
      text-align: center;
      color: #555;
      margin-bottom: 2rem;
    }

    .testimonial {
      background-color: #fefefe;
      border: 1px solid #ddd;
      border-radius: 12px;
      margin-bottom: 1.5rem;
      padding: 1.5rem;
      display: flex;
      align-items: center;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
      transition: transform 0.3s ease;
    }

    .testimonial:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.1);
    }

    .testimonial img {
      border-radius: 50%;
      margin-right: 1.5rem;
      width: 80px;
      height: 80px;
      object-fit: cover;
      border: color:rgb(0, 44, 116);
    }

    .testimonial-content {
      flex: 1;
    }

    .testimonial-content h3 {
      margin: 0 0 8px 0;
      color: #222;
      font-size: 1.2rem;
      font-weight: 700;
    }

    .testimonial-content p {
      margin: 0;
      color: #444;
      font-size: 1rem;
      line-height: 1.5;
    }

    .testimonial .icon {
      color: #ff9800;
      margin-right: 8px;
    }

    .footer {
      background-color: #2c3e50;
      color: white;
      text-align: center;
      padding: 1rem 0;
      position: fixed;
      width: 100%;
      bottom: 0;
    }

    @media (max-width: 768px) {
      .testimonial {
        flex-direction: column;
        text-align: center;
      }

      .testimonial img {
        margin-bottom: 1rem;
        margin-right: 0;
      }
    }
  </style>
</head>

<body>
  <header>
    <div class="container">
      <h1>Rental Mobil Pamulang</h1>
      <nav>
        <ul>
          <li><a href="index.php"><i class="fas fa-home icon"></i>Home</a></li>
          <li><a href="testimonials.php"><i class="fas fa-comments icon"></i>Testimonials</a></li>
      </nav>
    </div>
  </header>

  <section class="testimonials">
    <div class="container">
      <h2>Testimoni Pelanggan</h2>
      <p>Baca apa yang dikatakan pelanggan kami tentang Rental Mobil Pamulang.</p>

      <div class="testimonial">
        <img src="images/muka1.jpg" alt="Adam Smith">
        <div class="testimonial-content">
          <h3><i class="fas fa-user-circle icon"></i>Adam Smith</h3>
          <p>"Rental Mobil Pamulang membuat liburan kami jauh lebih menyenangkan. Kondisi mobil sangat bagus, dan proses
            pemesanan lancar. Sangat direkomendasikan!"</p>
        </div>
      </div>

      <div class="testimonial">
        <img src="images/muka2.jpg" alt="Imam Julio">
        <div class="testimonial-content">
          <h3><i class="fas fa-user-circle icon"></i>Imam Julio</h3>
          <p>"Layanan hebat dan harga terjangkau. Staf sangat membantu, dan kinerja mobil sempurna sepanjang perjalanan
            kami. Pasti akan menggunakan Wikay Rental lagi."</p>
        </div>
      </div>

      <div class="testimonial">
        <img src="images/muka3.jpg" alt="Michelle Lio">
        <div class="testimonial-content">
          <h3><i class="fas fa-user-circle icon"></i>Michelle Lio</h3>
          <p>"Saya terkesan dengan profesionalisme dan keramahan tim di Rental Mobil Pamulang. Kendaraannya bersih, dan proses
            penjemputan/pengantarannya sangat nyaman."</p>
        </div>
      </div>

      <div class="testimonial">
        <img src="images/muka4.jpg" alt="Nur Aini">
        <div class="testimonial-content">
          <h3><i class="fas fa-user-circle icon"></i>Nur Aini</h3>
          <p>"Rental Mobil Pamulang melebihi ekspektasi saya. Layanan pelanggannya terbaik, dan mobilnya persis seperti yang kami
            butuhkan untuk perjalanan kami."</p>
        </div>
      </div>

      <div class="testimonial">
        <img src="images/muka5.jpg" alt="Jaka Perwo">
        <div class="testimonial-content">
          <h3><i class="fas fa-user-circle icon"></i>Jaka Perwo</h3>
          <p>"Pelayanan yang luar biasa dari awal hingga akhir. Pemesanannya mudah, dan kondisi mobil sempurna. Saya
            pasti akan merekomendasikan Rental Mobil Pamulang kepada teman dan keluarga saya."</p>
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