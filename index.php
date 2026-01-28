<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Pencatatan Barang</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #FFF8F1; }
    .tab-active {
        background: linear-gradient(135deg,#FBBF24,#F59E0B); /* amber gradient */
        color:white;
    }
</style>
</head>
<body class="bg-amber-50 min-h-screen">

<!-- HEADER -->
<header class="bg-gradient-to-r from-amber-700 to-amber-900 text-white px-6 py-5">
  <div class="max-w-6xl mx-auto flex items-center gap-4">
    <div class="w-10 h-10 flex items-center justify-center">
        <img src="images/6.png" alt="Welcome" class="w-8 h-8 object-contain">
    </div>
    <div>
      <h1 class="font-bold">Sistem Pencatatan Barang</h1>
      <p class="text-sm text-amber-300">PT. AnandaRia</p>
    </div>
  </div>
</header>

<!-- TAB -->
<nav class="bg-white shadow">
  <div class="max-w-6xl mx-auto px-6 py-3 flex gap-2 items-center">
    <a href="products.php" class="px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-amber-100">📦 Data Barang</a>
    <a href="employees.php" class="px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-amber-100">👥 Data Karyawan</a>

    <?php if(isset($_SESSION['user'])): ?>
        <span class="ml-auto text-amber-700 font-semibold">👋 <?= htmlspecialchars($_SESSION['user']['name']); ?></span>
        <a href="logout.php" class="ml-4 text-red-500 text-sm hover:underline">Logout</a>
    <?php else: ?>
        <a href="login.php" class="ml-auto text-amber-700 font-semibold px-4 py-2 rounded-lg hover:bg-amber-100 transition">
            🔑 Login
        </a>
    <?php endif; ?>
  </div>
</nav>

<!-- CONTENT -->
<main class="max-w-6xl mx-auto px-6 py-8">
  <div class="bg-white rounded-2xl shadow p-10 text-center">
    <?php if(isset($_SESSION['user'])): ?>
        <h2 class="text-2xl font-bold text-amber-800 mb-2">
            Selamat Datang, <?= htmlspecialchars($_SESSION['user']['name']); ?> 👋
        </h2>
        <p class="text-amber-600">Silakan pilih menu di atas untuk mulai.</p>
    <?php else: ?>
        <h2 class="text-2xl font-bold text-amber-800 mb-2">
            Selamat Datang di Sistem Pencatatan Barang
        </h2>
        <p class="text-amber-600">Silakan login untuk mulai menggunakan aplikasi.</p>
        <a href="login.php" class="mt-4 inline-block bg-amber-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-amber-700 transition">
            🔑 Login
        </a>
    <?php endif; ?>
  </div>
</main>

</body>
</html>
