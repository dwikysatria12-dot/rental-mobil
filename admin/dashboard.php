<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ===== BACKGROUND DASHBOARD DENGAN GAMBAR MOBIL ===== */
.dashboard {
  flex-grow: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  text-align: center;
  padding: 4rem 1rem;
  position: relative;
  z-index: 1;

  /* Background mobil */
  background: 
    linear-gradient(
      rgba(0, 0, 0, 0.55),
      rgba(0, 0, 0, 0.65)
    ),
    url("https://images.unsplash.com/photo-1503376780353-7e6692767b70");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
}

/* Judul */
.dashboard h2 {
  color: #ffffff;
  margin-bottom: 2.5rem;
  font-size: 2.4rem;
  font-weight: 700;
  text-shadow: 0 4px 15px rgba(0,0,0,0.6);
}

/* Grid menu */
.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2rem;
  width: 100%;
  max-width: 1100px;
  z-index: 2;
}

/* Card menu */
.menu-item {
  background: rgba(255, 255, 255, 0.18);
  border-radius: 1.5rem;
  padding: 2.2rem 1.5rem;
  backdrop-filter: blur(14px);
  box-shadow: 0 15px 35px rgba(0,0,0,0.35);
  transition: all 0.35s ease;
  color: white;
  cursor: pointer;
  text-align: center;
  border: 1px solid rgba(255, 255, 255, 0.25);
}

.menu-item:hover {
  transform: translateY(-12px) scale(1.05);
  box-shadow: 0 20px 45px rgba(0,0,0,0.5);
}

/* Icon */
.menu-item i {
  font-size: 3.2rem;
  margin-bottom: 1rem;
  color: #facc15; /* kuning mobil */
}

/* Link */
.menu-item a {
  display: block;
  color: #ffffff;
  font-size: 1.25rem;
  font-weight: 700;
  text-decoration: none;
  margin-top: 0.5rem;
}

.menu-item a:hover {
  color: #e5e7eb;
}

  </style>
</head>
<body>

  <div class="navbar text-end justify-content-end">
    <a href="logout.php" class="btn btn-primary" ><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>

  <div class="dashboard">
  <h2>🚗 Selamat Datang, <?= htmlspecialchars($_SESSION['admin_username']) ?></h2>

  <div class="menu-grid">
    <div class="menu-item" onclick="location.href='prosesbooking.php'">
      <i class="fas fa-calendar-check"></i>
      <a href="prosesbooking.php">Proses Booking</a>
    </div>

    <div class="menu-item" onclick="location.href='daftarmobil.php'">
      <i class="fas fa-car-side"></i>
      <a href="daftarmobil.php">Daftar Mobil</a>
    </div>

    <div class="menu-item" onclick="location.href='datamasuk.php'">
      <i class="fas fa-file-invoice-dollar"></i>
      <a href="datamasuk.php">Data Masuk</a>
    </div>

    <div class="menu-item" onclick="location.href='datakeluar.php'">
      <i class="fas fa-user-check"></i>
      <a href="datakeluar.php">Data Keluar</a>
    </div>

    <div class="menu-item" onclick="location.href='laporan.php'">
      <i class="fas fa-chart-line"></i>
      <a href="laporan.php">Laporan</a>
    </div>
  </div>
</div>

  </div>

</body>
</html>
