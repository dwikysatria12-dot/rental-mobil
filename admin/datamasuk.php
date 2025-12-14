<?php
session_start();
include '../koneksi.php';

// Proses selesai
if (isset($_POST['selesai_id'])) {
  $id = intval($_POST['selesai_id']);
  $result = $conn->query("SELECT mobil_id FROM bookings WHERE id = $id");
  $booking = $result->fetch_assoc();
  if ($booking) {
    $conn->query("UPDATE bookings SET status='Selesai' WHERE id=$id");
  }
}
// Proses batal
if (isset($_POST['batal_id'])) {
  $id = intval($_POST['batal_id']);
  $conn->query("UPDATE bookings SET status='Batal' WHERE id=$id");
}
// Update otomatis
$conn->query("
    UPDATE bookings 
    SET status='Selesai' 
    WHERE status='Dikonfirmasi' 
    AND DATE_ADD(tgl_sewa, INTERVAL lama_sewa DAY) <= CURDATE()
");

// Ambil data booking yang dikonfirmasi
$result = $conn->query("SELECT b.id, b.user_id, m.nama_mobil, b.nama_pelanggan, b.nomor_telepon, b.tgl_sewa, b.lama_sewa, b.total 
                        FROM bookings b 
                        JOIN mobil m ON b.mobil_id = m.id 
                        WHERE b.status='Dikonfirmasi' ORDER BY b.tgl_sewa DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Data Masuk - Admin</title>
  <style>
    /* FONT & BASE */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f3f4f6;
      color: #374151;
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
    }

    nav {
      display: flex;
      gap: 1rem;
    }

    nav a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      padding: 0.5rem 1rem;
      background-color: #6366f1;
      border-radius: 0.375rem;
      transition: background-color 0.3s ease;
    }

    nav a:hover {
      background-color: #4338ca;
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
      max-width: 1000px;
      margin: 2rem auto;
      padding: 0 1rem;
    }

    h1 {
      font-size: 2rem;
      font-weight: 700;
      margin-bottom: 1.5rem;
      color: #1e293b;
      text-align: center;
    }

    table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0 0.75rem;
      font-size: 1rem;
      background-color: transparent;
    }

    th,
    td {
      padding: 1rem 1.25rem;
      text-align: left;
      background-color: white;
      border-radius: 0.5rem;
      box-shadow: 0 1px 3px rgb(0 0 0 / 0.1);
      vertical-align: middle;
    }

    th {
      background-color: #c7d2fe;
      color: #3730a3;
      font-weight: 700;
    }

    tbody tr:hover td {
      background-color: #e0e7ff;
    }

    .actions form {
      display: inline-block;
      margin-right: 0.5rem;
    }

    button {
      padding: 0.5rem 1.25rem;
      font-weight: 700;
      border: none;
      border-radius: 0.375rem;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
      user-select: none;
      color: white;
    }

    button.selesai {
      background-color: #4f46e5;
    }

    button.selesai:hover {
      background-color: #4338ca;
      transform: scale(1.05);
    }

    button.batal {
      background-color: #ef4444;
    }

    button.batal:hover {
      background-color: #dc2626;
      transform: scale(1.05);
    }

    .empty-msg {
      color: #6b7280;
      font-style: italic;
      text-align: center;
      margin-top: 2rem;
    }

    /* Responsive */
    @media (max-width: 768px) {

      th,
      td {
        padding: 0.75rem;
        font-size: 0.9rem;
      }

      nav {
        flex-wrap: wrap;
      }

      nav a {
        flex-grow: 1;
        text-align: center;
      }
    }
  </style>
</head>

<body>
  <header>
    <div><i class="fas fa-car-side"></i> Data Masuk</div>
    <a class="btn-back" href="dashboard.php"><i class="fas fa-home"></i> Kembali ke Home</a>

  </header>
  <main>
    <h1>Data Konfirmasi Peminjaman</h1>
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
            <th>Total (Rp)</th>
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
              <td><?= intval($row['lama_sewa']) ?></td>
              <td><?= number_format($row['total'], 0, ',', '.') ?></td>
              <td class="actions">
                <form method="post" onsubmit="return confirm('Yakin ingin menandai sebagai selesai?');">
                  <input type="hidden" name="selesai_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="selesai">Selesai</button>
                </form>
                <form method="post" onsubmit="return confirm('Yakin ingin menandai sebagai batal?');">
                  <input type="hidden" name="batal_id" value="<?= $row['id'] ?>">
                  <button type="submit" class="batal">Batal</button>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php } else { ?>
      <p class="empty-msg">Tidak ada booking yang dikonfirmasi saat ini.</p>
    <?php } ?>
  </main>
  <!-- Teks berjalan -->
  <div
    style="background: #e0e7ff; overflow: hidden; white-space: nowrap; text-align: center; font-size: 0.85rem; color: #4338ca; font-weight: 600; padding: 0.5rem 0;">
    <div style="display: inline-block; animation: marquee 20s linear infinite;">
      &copy; 2025 Rental Mobil Pamulang- Dwiky All rights reserved.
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