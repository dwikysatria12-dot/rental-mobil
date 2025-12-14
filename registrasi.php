<?php
$showSuccess = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password']; // password langsung, tanpa hashing
    $email = $_POST['email'];

    $conn = new mysqli('localhost', 'root', '', 'program_rental');

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Cek apakah username sudah digunakan
    $check = $conn->prepare("SELECT users_id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $errorMessage = "Username sudah digunakan. Silakan pilih username lain.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $password, $email);

        if ($stmt->execute()) {
            $showSuccess = true;
        } else {
            $errorMessage = "Terjadi kesalahan saat registrasi. Silakan coba lagi.";
        }

        $stmt->close();
    }

    $check->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daftar Member</title>
    <link rel="stylesheet" href="css/style3.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Daftar Member</h2>
        <p class="subtitle">Buat Member - Member Ajah!</p>

        <!-- Pesan jika sukses atau gagal -->
        <?php if ($showSuccess): ?>
            <div class="alert success">Daftar Member berhasil! Silakan login.</div>
        <?php elseif (!empty($errorMessage)): ?>
            <div class="alert error"><?= htmlspecialchars($errorMessage) ?></div>
        <?php endif; ?>

        <!-- Form registrasi -->
        <form method="post">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Masukkan username" required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="Masukkan email" required>
            </div>

            <button type="submit" class="btn-primary">Simpan</button>
        </form>

        <p class="login-link">
            Sudah punya akun? <a href="login.php">Login di sini</a>
        </p>
    </div>
</div>
</body>
</html>
