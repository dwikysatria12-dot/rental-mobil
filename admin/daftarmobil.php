<?php
session_start();
include '../koneksi.php';

// Tambah mobil baru
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nama_mobil'], $_POST['stok'], $_POST['harga'])) {
  $nama = $conn->real_escape_string($_POST['nama_mobil']);
  $stok = intval($_POST['stok']);
  $harga = floatval($_POST['harga']);

  $gambar = null;
  if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
    $targetDir = "../images/";
    $gambar = basename($_FILES['gambar']['name']);
    $targetFilePath = $targetDir . $gambar;
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    if (in_array($imageFileType, $allowedTypes)) {
      move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFilePath);
    } else {
      echo "Format gambar tidak didukung.";
      exit;
    }
  }

  $conn->query("INSERT INTO mobil (nama_mobil, stok, harga, gambar) VALUES ('$nama', $stok, $harga, '$gambar')");
  header("Location: daftarmobil.php");
  exit;
}

// Hapus mobil
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("DELETE FROM mobil WHERE id=$id");
  header("Location: daftarmobil.php");
  exit;
}

// Ambil data mobil untuk diedit
$editData = null;
if (isset($_GET['edit'])) {
  $id = intval($_GET['edit']);
  $resultEdit = $conn->query("SELECT * FROM mobil WHERE id=$id LIMIT 1");
  $editData = $resultEdit->fetch_assoc();
}

// Update mobil
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'], $_POST['update_nama_mobil'], $_POST['update_stok'], $_POST['update_harga'])) {
  $id = intval($_POST['update_id']);
  $nama = $conn->real_escape_string($_POST['update_nama_mobil']);
  $stok = intval($_POST['update_stok']);
  $harga = floatval($_POST['update_harga']);

  $gambar = $editData['gambar']; // simpan gambar lama
  if (isset($_FILES['update_gambar']) && $_FILES['update_gambar']['error'] == 0) {
    $targetDir = "../images/";
    $gambar = basename($_FILES['update_gambar']['name']);
    $targetFilePath = $targetDir . $gambar;
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    if (in_array($imageFileType, $allowedTypes)) {
      move_uploaded_file($_FILES['update_gambar']['tmp_name'], $targetFilePath);
    } else {
      echo "Format gambar tidak didukung.";
      exit;
    }
  }

  $conn->query("UPDATE mobil SET nama_mobil='$nama', stok=$stok, harga=$harga, gambar='$gambar' WHERE id=$id");
  header("Location: daftarmobil.php");
  exit;
}

// Ambil semua data mobil
$result = $conn->query("SELECT * FROM mobil ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Daftar Mobil - Admin</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #f3f4f6;
      color: #374151;
      margin: 0;
      padding: 0;
    }

    header {
      background-color: #4f46e5;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-weight: 700;
      font-size: 1.25rem;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    header a.btn-home {
      background-color: #22c55e;
      color: white;
      text-decoration: none;
      padding: 0.5rem 1.25rem;
      border-radius: 0.375rem;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    header a.btn-home:hover {
      background-color: #16a34a;
    }

    main {
      max-width: 1100px;
      margin: 2rem auto;
      padding: 1rem 2rem;
    }

    h1 {
      font-size: 2rem;
      font-weight: 800;
      margin-bottom: 1.5rem;
      color: #1e293b;
      text-align: center;
    }


    .flex-wrapper {
      display: flex;
      gap: 2rem;
      align-items: flex-start;
      flex-wrap: wrap;
    }

    .form-section {
      flex: 1 1 35%;
      min-width: 300px;
    }

    .table-section {
      flex: 1 1 60%;
      min-width: 300px;
    }

    form {
      background: white;
      padding: 1.5rem 2rem;
      border-radius: 12px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
      margin-bottom: 2rem;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }

    form label {
      display: block;
      margin-top: 1rem;
      margin-bottom: 0.5rem;
      font-weight: 600;
      color: #374151;
    }

    form input[type="text"],
    form input[type="number"],
    form input[type="file"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 1rem;
      transition: border-color 0.3s ease;
    }

    form input:focus {
      border-color: #4f46e5;
      outline: none;
    }

    form button {
      margin-top: 1.5rem;
      background-color: #4f46e5;
      color: white;
      font-weight: 600;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    form button:hover {
      background-color: #4338ca;
      transform: scale(1.05);
    }

    /* Table styles */
    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 1rem;
      font-size: 1rem;
    }

    th,
    td {
      text-align: left;
      padding: 1rem 1.5rem;
      background: white;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
      vertical-align: middle;
    }

    th {
      background: #c7d2fe;
      color: #4338ca;
      font-weight: 700;
    }

    td img {
      max-width: 120px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease;
    }

    td img:hover {
      transform: scale(1.05);
    }

    a.edit-btn,
    a.delete-btn {
      display: inline-block;
      padding: 0.5rem 1.25rem;
      border-radius: 8px;
      font-weight: 600;
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
      user-select: none;
      margin-right: 0.5rem;
    }

    a.edit-btn {
      background-color: #4f46e5;
      color: white;
    }

    a.edit-btn:hover {
      background-color: #4338ca;
      transform: scale(1.05);
    }

    a.delete-btn {
      background-color: #ef4444;
      color: white;
    }

    a.delete-btn:hover {
      background-color: #dc2626;
      transform: scale(1.05);
    }

    /* Responsive cards container */
    .cards-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 1.5rem;
      margin-top: 2rem;
    }

    /* Individual card styling */
    .car-card {
      background: white;
      border-radius: 16px;
      box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
      overflow: hidden;
      display: flex;
      flex-direction: column;
      transition: box-shadow 0.3s ease, transform 0.2s ease;
    }

    .car-card:hover {
      box-shadow: 0 8px 20px rgb(0 0 0 / 0.15);
      transform: translateY(-5px);
    }

    .car-img {
      width: 100%;
      height: 160px;
      object-fit: cover;
      border-bottom: 2px solid #4f46e5;
    }

    .car-details {
      padding: 1rem 1.5rem;
      flex-grow: 1;
    }

    .car-name {
      font-weight: 700;
      font-size: 1.25rem;
      color: #4f46e5;
      margin-bottom: 0.5rem;
    }

    .car-info {
      color: #6b7280;
      margin-bottom: 1rem;
      font-size: 0.95rem;
    }

    .car-price {
      font-weight: 700;
      font-size: 1.1rem;
      margin-bottom: 1rem;
      color: #2563eb;
    }

    .card-actions {
      padding: 0 1.5rem 1.5rem;
    }

    .card-actions a {
      margin-right: 0.75rem;
    }

    /* Responsive tweaks */
    @media (max-width: 768px) {
      form {
        max-width: 100%;
        padding: 1rem 1rem;
      }

      th,
      td {
        padding: 0.75rem 1rem;
      }

      header {
        font-size: 1rem;
        padding: 0.75rem 1rem;
      }
    }
  </style>
</head>

<body>

  <header>
    <div><i class="fas fa-car-side"></i> Daftar Mobil</div>
    <a class="btn-back" href="dashboard.php"><i class="fas fa-home"></i> Kembali ke Home</a>
  </header>

  <main>
    <div class="flex-wrapper">
      <div class="form-section">
        <h1 style="text-align:center"><?= $editData ? "Edit Mobil" : "Tambah Mobil Baru" ?></h1>

        <form method="post" enctype="multipart/form-data">
          <?php if ($editData): ?>
            <input type="hidden" name="update_id" value="<?= htmlspecialchars($editData['id']) ?>">
            <label for="update_nama_mobil">Nama Mobil</label>
            <input type="text" id="update_nama_mobil" name="update_nama_mobil" required
              value="<?= htmlspecialchars($editData['nama_mobil']) ?>">

            <label for="update_stok">Stok</label>
            <input type="number" id="update_stok" name="update_stok" min="0" required
              value="<?= htmlspecialchars($editData['stok']) ?>">

            <label for="update_harga">Harga (Rp)</label>
            <input type="number" id="update_harga" name="update_harga" min="0" step="0.01" required
              value="<?= htmlspecialchars($editData['harga']) ?>">

            <label for="update_gambar">Ganti Gambar (kosongkan jika tidak ingin mengubah)</label>
            <input type="file" id="update_gambar" name="update_gambar" accept="image/*">

            <button type="submit">Update Mobil</button>
            <a href="daftarmobil.php"
              style="display:inline-block; margin-top:1rem; color:#4f46e5; font-weight:600;">Batal</a>

          <?php else: ?>
            <label for="nama_mobil">Nama Mobil</label>
            <input type="text" id="nama_mobil" name="nama_mobil" required>

            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required>

            <label for="harga">Harga (Rp)</label>
            <input type="number" id="harga" name="harga" min="0" step="0.01" required>

            <label for="gambar">Gambar Mobil</label>
            <input type="file" id="gambar" name="gambar" accept="image/*" required>

            <button type="submit">Tambah Mobil</button>
          <?php endif; ?>
        </form>

        <div class="table-section">
          <h1 style="text-align:center">Daftar Mobil</h1>
          <?php if ($result->num_rows === 0): ?>
            <p style="color:#6b7280;">Belum ada data mobil.</p>
          <?php else: ?>
            <table>
              <thead>
                <tr>
                  <th>Gambar</th>
                  <th>Nama Mobil</th>
                  <th>Stok</th>
                  <th>Harga (Rp)</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                  <tr>
                    <td><img src="../images/<?= htmlspecialchars($row['gambar']) ?>"
                        alt="<?= htmlspecialchars($row['nama_mobil']) ?>" /></td>
                    <td><?= htmlspecialchars($row['nama_mobil']) ?></td>
                    <td><?= intval($row['stok']) ?></td>
                    <td><?= number_format(floatval($row['harga']), 2, ',', '.') ?></td>
                    <td>
                      <a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                      <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus mobil ini?')"
                        class="delete-btn">Hapus</a>
                    </td>
                  </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="cards-container">
          <?php
          // Loop ulang data supaya muncul juga dalam card grid
          $result->data_seek(0);
          while ($row = $result->fetch_assoc()):
            ?>
            <div class="car-card">
              <img src="../images/<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_mobil']) ?>"
                class="car-img" />
              <div class="car-details">
                <div class="car-name"><?= htmlspecialchars($row['nama_mobil']) ?></div>
                <div class="car-info">Stok: <?= intval($row['stok']) ?></div>
                <div class="car-price">Rp <?= number_format(floatval($row['harga']), 0, ',', '.') ?></div>
              </div>
              <div class="card-actions">
                <a href="?edit=<?= $row['id'] ?>" class="edit-btn">Edit</a>
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus mobil ini?')"
                  class="delete-btn">Hapus</a>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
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