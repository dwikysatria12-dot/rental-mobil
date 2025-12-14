<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['admin_logged_in'])) {
  header('Location: ../login.php');
  exit;
}

// Konfirmasi booking
if (isset($_POST['confirm_id'])) {
  $id = intval($_POST['confirm_id']);
  $booking = $conn->query("SELECT mobil_id FROM bookings WHERE id = $id")->fetch_assoc();
  if ($booking) {
    $mobil_id = $booking['mobil_id'];
    $conn->query("UPDATE bookings SET status='Dikonfirmasi' WHERE id = $id");
  }
  header("Location: prosesbooking.php");
  exit;
}

// Hapus booking
if (isset($_POST['delete_id'])) {
  $id = intval($_POST['delete_id']);
  $conn->query("DELETE FROM bookings WHERE id = $id");
  header("Location: prosesbooking.php");
  exit;
}

// Ambil data booking dengan status pending
$result = $conn->query("
    SELECT b.id, b.user_id, m.nama_mobil, b.nama_pelanggan, b.nomor_telepon, b.tgl_sewa, b.lama_sewa, b.total
    FROM bookings b
    JOIN mobil m ON b.mobil_id = m.id
    WHERE b.status='Pending'
    ORDER BY b.tgl_sewa DESC
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Proses Booking</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f9fafb;
      margin: 0;
      color: #374151;
    }

    header {
      background: #4f46e5;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .btn-back {
      background: white;
      color: #4f46e5;
      padding: 0.5rem 1rem;
      border-radius: 0.5rem;
      font-weight: 600;
      text-decoration: none;
      transition: background 0.3s ease;
    }

    .btn-back:hover {
      background: #e0e7ff;
    }


    main {
      max-width: 1100px;
      margin: 2rem auto;
      padding: 1rem;
    }

    h1 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }

    table {
      width: 100%;
      border-spacing: 0 1rem;
      font-size: 0.95rem;
    }

    th,
    td {
      padding: 1rem;
      background: #fff;
      border-radius: 0.75rem;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    th {
      background: #e0e7ff;
      color: #4338ca;
      font-weight: bold;
    }

    tbody tr:hover td {
      background: #f3f4f6;
      transition: background 0.2s ease;
    }

    button {
      background: #4f46e5;
      color: white;
      border: none;
      padding: 0.5rem 1rem;
      font-size: 0.9rem;
      font-weight: 600;
      border-radius: 0.5rem;
      cursor: pointer;
    }

    button:hover {
      background: #4338ca;
    }

    button.danger {
      background: #ef4444;
    }

    button.danger:hover {
      background: #dc2626;
    }

    form {
      display: inline;
    }

    .info {
      color: #6b7280;
      margin-bottom: 1.5rem;
    }
  </style>
</head>

<body>
  <header>
    <div><i class="fas fa-car-side"></i> Proses Booking</div>
    <a class="btn-back" href="dashboard.php"><i class="fas fa-home"></i> Kembali ke Home</a>

  </header>

  <main>
    <h1>Booking Pending</h1>
    <p class="info">Konfirmasi pembayaran secara manual, lalu klik "Konfirmasi" untuk menyetujui booking.</p>

    <?php if ($result->num_rows > 0) { ?>
      <table>
        <thead>
          <tr>
            <th>ID User</th>
            <th>Nama Mobil</th>
            <th>Nama Pelanggan</th>
            <th>No Telepon</th>
            <th>Tanggal Sewa</th>
            <th>Lama Sewa</th>
            <th>Total</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars($row['user_id']) ?></td>
              <td><?= htmlspecialchars($row['nama_mobil']) ?></td>
              <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
              <td><?= htmlspecialchars($row['nomor_telepon']) ?></td>
              <td><?= htmlspecialchars($row['tgl_sewa']) ?></td>
              <td><?= htmlspecialchars($row['lama_sewa']) ?> hari</td>
              <td>Rp<?= number_format($row['total'], 0, ',', '.') ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Yakin ingin konfirmasi booking ini?');">
                  <input type="hidden" name="confirm_id" value="<?= $row['id'] ?>">
                  <button type="submit">Konfirmasi</button>
                </form>
                <form method="post" onsubmit="return confirm('Yakin ingin menghapus booking ini?');"
                  style="display:inline;">
                  <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="danger" style="margin-left: 5px;">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php } else { ?>
      <p>Tidak ada booking pending saat ini.</p>
    <?php } ?>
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