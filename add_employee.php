<?php
require 'auth.php';
require 'db.php';

$user = $_SESSION['user'];

if ($user['role'] !== 'admin') {
    echo "Anda tidak memiliki izin untuk mengakses halaman ini.";
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $name     = trim($_POST['name']);
    $phone    = trim($_POST['phone']);
    $address  = trim($_POST['address']);

    if ($username == '' || $password == '' || $name == '') {
        $error = 'Silakan isi semua field yang wajib.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Username sudah digunakan.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password, name, phone, address, role) VALUES (?, ?, ?, ?, ?, "cashier")');
            if ($stmt->execute([$username, $hashed_password, $name, $phone, $address])) {
                header('Location: employees.php');
                exit();
            } else {
                $error = 'Gagal menambahkan karyawan/kasir.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Karyawan/Kasir - Mini Market</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        h2 {
            color: #343a40;
            text-align: center;
            margin-bottom: 20px;
        }

        nav {
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        nav a {
            color: #6C63FF;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        nav a:hover {
            background-color: #6C63FF;
            color: white;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 10px;
            font-weight: bold;
        }

        input[type="text"], input[type="password"], textarea {
            padding: 10px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            margin-top: 5px;
            width: 100%;
            box-sizing: border-box;
        }

        textarea {
            resize: vertical;
            height: 100px;
        }

        button {
            margin-top: 20px;
            padding: 10px;
            background-color: #6C63FF;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: wheat;
        }

        hr {
            border: 0;
            height: 1px;
            background: #ddd;
        }

        .error-message {
            color: red;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Tambah Karyawan/Kasir</h2>
        <nav>
            <a href="employees.php">Kembali ke Data Karyawan/Kasir</a>
            <a href="index.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </nav>
        <hr>
        <?php if ($error): ?>
            <p class="error-message"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <form method="post" action="add_employee.php">
            <label>Username (Nama Karyawan):</label>
            <input type="text" name="username" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Nama Karyawan:</label>
            <input type="text" name="name" required>
            <label>Nomor Telepon:</label>
            <input type="text" name="phone">
            <label>Alamat:</label>
            <textarea name="address"></textarea>
            <button type="submit">Tambah</button>
        </form>
    </div>
</body>
</html>
