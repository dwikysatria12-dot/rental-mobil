<?php
session_start();
include 'koneksi.php';

// Jika user sudah login, redirect ke index
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

// Proses login
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verifikasi password tanpa hashing
        if ($password === $user['password']) { // Bandingkan password langsung
            $_SESSION['user_id'] = $user['users_id']; // Ganti 'id' dengan 'users_id' jika perlu
            $_SESSION['username'] = $user['username'];

            // Redirect ke halaman yang diminta atau index
            if (isset($_GET['redirect'])) {
                header("Location: " . urldecode($_GET['redirect']));
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Password salah.";
        }
    } else {
        $error = "Username tidak ditemukan.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - Rental Mobil Pamulang</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            min-height: 100vh;

            /* BACKGROUND MOBIL */
            background-image: url("https://images.unsplash.com/photo-1503376780353-7e6692767b70");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            position: relative;
        }

        /* OVERLAY */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
        }

        header {
            background: rgba(44, 62, 80, 0.9);
            color: white;
            padding: 20px 0;
            text-align: center;
            border-bottom: 3px solid #2980b9;
        }

        header h1 {
            margin-bottom: 10px;
        }

        nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }

        nav a:hover {
            background-color: #ff6b6b;
        }

        .login-box {
            max-width: 400px;
            margin: 80px auto;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        .login-box h2 {
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        .login-box input:focus {
            border-color: #2980b9;
            box-shadow: 0 0 0 3px rgba(41, 128, 185, 0.2);
            outline: none;
        }

        .login-box input[type="submit"] {
            background: #2980b9;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: bold;
            width: 100%;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.3s, transform 0.2s;
        }

        .login-box input[type="submit"]:hover {
            background: #1f6fa8;
            transform: translateY(-2px);
        }

        .register-link {
            display: inline-block;
            margin-top: 15px;
            color: #2980b9;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .register-link:hover {
            text-decoration: underline;
        }

        .error {
            color: #e74c3c;
            background: #fdecea;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 0.95rem;
        }

        .footer {
            background: rgba(44, 62, 80, 0.9);
            color: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 80px;
            border-top: 3px solid #2980b9;
        }

        /* MARQUEE */
        @keyframes marquee {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }
    </style>
</head>

<body>
    
        <nav>
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
            </ul>
        </nav>
    

    <div class="login-box">
        <h2><i class="fas fa-lock"></i> Login Member</h2>

        <?php if (isset($error)) echo "<div class='error'>$error</div>"; ?>

        <form method="post" action="login.php<?php
            if (isset($_GET['redirect'])) echo '?redirect=' . urlencode($_GET['redirect']);
        ?>">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" value="Login">
        </form>

        <a href="registrasi.php" class="register-link">
            <i class="fas fa-user-plus"></i> Daftar Member
        </a>
    </div>

</body>


</html>

</body>

</html>