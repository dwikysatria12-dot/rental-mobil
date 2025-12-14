<?php
session_start();
include '../koneksi.php';

// Jika tombol "Selesai" diklik
if (isset($_POST['selesai_id'])) {
  $id = intval($_POST['selesai_id']);
  $result = $conn->query("SELECT mobil_id FROM bookings WHERE id = $id");
  $booking = $result->fetch_assoc();
  var_dump($booking);

  if ($booking) {
    $mobil_id = $booking['mobil_id'];
    $conn->query("UPDATE bookings SET status='Selesai' WHERE id=$id");
    $conn->query("UPDATE mobil SET stok = stok + 1 WHERE id = $mobil_id");
  }
}

// Hapus booking
if (isset($_POST['delete_id'])) {
  $delete_id = intval($_POST['delete_id']);
  $result = $conn->query("SELECT mobil_id FROM bookings WHERE id = $delete_id");
  $booking = $result->fetch_assoc();
  if ($booking) {
    $mobil_id = $booking['mobil_id'];
    $conn->query("DELETE FROM bookings WHERE id = $delete_id");
    $conn->query("UPDATE mobil SET stok = stok + 1 WHERE id = $mobil_id");
  }
}

// Ambil data booking selesai
$result = $conn->query("SELECT b.id, b.user_id, m.nama_mobil, b.nama_pelanggan, b.nomor_telepon, b.tgl_sewa, b.lama_sewa, b.total 
                        FROM bookings b 
                        JOIN mobil m ON b.mobil_id = m.id 
                        WHERE b.status='Selesai' 
                        ORDER BY b.tgl_sewa DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Data Keluar - Admin</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      background-color: #f9fafb;
      color: #111827;
    }

    header {
      background-color: #4f46e5;
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 1.25rem;
      font-weight: 600;
    }

    .btn-home {
      background-color: #10b981;
      color: white;
      text-decoration: none;
      padding: 0.5rem 1rem;
      border-radius: 8px;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .btn-home:hover {
      background-color: #059669;
    }

    main {
      max-width: 1100px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    h1 {
      font-size: 2rem;
      font-weight: 700;
      color: #4f46e5;
      margin-bottom: 1.5rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
      border-radius: 12px;
      overflow: hidden;
    }

    th,
    td {
      padding: 1rem;
      text-align: left;
      border-bottom: 1px solid #e5e7eb;
    }

    th {
      background-color: #e0e7ff;
      color: #4338ca;
      font-weight: 700;
    }

    tbody tr:hover {
      background-color: #eef2ff;
    }

    form {
      display: inline;
    }

    button {
      padding: 0.4rem 0.75rem;
      font-weight: 600;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .btn-selesai {
      background-color: #4f46e5;
      color: white;
      margin-bottom: 0.3rem;
    }

    .btn-selesai:hover {
      background-color: #4338ca;
    }

    .btn-delete {
      background-color: #ef4444;
      color: white;
    }

    .btn-delete:hover {
      background-color: #dc2626;
    }

    .empty-msg {
      color: #6b7280;
      font-style: italic;
      text-align: center;
      margin-top: 2rem;
    }

    @media (max-width: 768px) {

      table,
      thead,
      tbody,
      th,
      td,
      tr {
        display: block;
      }

      th {
        position: absolute;
        left: -9999px;
      }

      td {
        position: relative;
        padding-left: 50%;
        border-bottom: 1px solid #e5e7eb;
        margin-bottom: 1rem;
      }

      td::before {
        position: absolute;
        top: 1rem;
        left: 1rem;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: 700;
        color: #6b7280;
      }

      td:nth-child(1)::before {
        content: "Id User";
      }

      td:nth-child(2)::before {
        content: "Nama Mobil";
      }

      td:nth-child(3)::before {
        content: "Nama Pelanggan";
      }

      td:nth-child(4)::before {
        content: "Nomor Telepon";
      }

      td:nth-child(5)::before {
        content: "Tanggal Sewa";
      }

      td:nth-child(6)::before {
        content: "Lama Sewa (hari)";
      }

      td:nth-child(7)::before {
        content: "Total";
      }

      td:nth-child(8)::before {
        content: "Aksi";
      }
    }
  </style>
</head>

<body>

  <header>
    <div>Data Keluar</div>
    <a class="btn-home" href="dashboard.php">HOME</a>
  </header>

  <main>
    <h1>Daftar Booking Selesai</h1>
    <?php if ($result->num_rows > 0) { ?>
      <table>
        <thead>
          <tr>
            <th>Id User</th>
            <th>Nama Mobil</th>
            <th>Nama Pelanggan</th>
            <th>Nomor Telepon</th>
            <th>Tanggal Sewa</th>
            <th>Lama Sewa (hari)</th>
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
              <td><?= htmlspecialchars($row['lama_sewa']) ?></td>
              <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
              <td>
                <form method="post" onsubmit="return confirm('Tandai sebagai selesai?')">
                  <input type="hidden" name="selesai_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn-selesai">Selesai</button>
                </form>
                <form method="post" onsubmit="return confirm('Hapus booking ini?')">
                  <input type="hidden" name="delete_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="btn-delete">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php } else { ?>
      <p class="empty-msg">Tidak ada booking yang selesai saat ini.</p>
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