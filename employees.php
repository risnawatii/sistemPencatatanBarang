<?php
require 'auth.php';
require 'db.php';
$employees = $pdo->query("SELECT id,name,phone FROM users WHERE role='cashier'")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Data Karyawan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-amber-50">
<!-- HEADER -->
<header class="bg-gradient-to-r from-amber-700 to-amber-900 text-white px-6 py-5">
  <div class="max-w-6xl mx-auto flex items-center gap-4">
    <div class="w-10 h-10 flex items-center justify-center">
      <img src="images/6.png" alt="Karyawan" class="w-8 h-8 object-contain">
      
    </div>
    <div>
      <h1 class="font-bold">Sistem Pencatatan Barang</h1>
      <p class="text-sm text-amber-300">PT. Maju Bersama</p>
    </div>
  </div>
</header>

<nav class="bg-amber-100 shadow">
  <div class="max-w-6xl mx-auto px-6 py-3 flex gap-2">
    <a href="products.php" class="flex items-center gap-1 px-5 py-2.5 rounded-xl text-sm hover:bg-amber-200 text-amber-800">
      <img src="images/8.png" alt="Data Barang" class="w-5 h-5">
      <span>Data Barang</span>
    </a>
    <a class="flex items-center gap-1 px-5 py-2.5 rounded-xl font-semibold bg-amber-300 text-amber-900 shadow text-sm">
      <img src="images/9.png" alt="Data Karyawan" class="w-5 h-5">
      <span>Data Karyawan</span>
    </a>
  </div>
</nav>

<main class="max-w-6xl mx-auto px-6 py-6">

<div class="bg-white rounded-xl shadow overflow-hidden">
  <table class="w-full">
    <thead class="bg-amber-100 text-sm text-amber-800">
      <tr>
        <th class="p-4">ID</th>
        <th>Nama</th>
        <th>Telepon</th>
        <th class="text-center">Aksi</th>
      </tr>
    </thead>

    <tbody>
      <?php if (!$employees): ?>
        <tr>
          <td colspan="4" class="p-6 text-center text-amber-400">
            Belum ada karyawan
          </td>
        </tr>
      <?php endif; ?>

      <?php foreach ($employees as $e): ?>
      <tr class="border-t hover:bg-amber-50">
        <td class="p-4 text-amber-900"><?= htmlspecialchars($e['id']); ?></td>
        <td class="text-amber-900"><?= htmlspecialchars($e['name']); ?></td>
        <td class="text-amber-900"><?= htmlspecialchars($e['phone']); ?></td>

        <!-- AKSI -->
        <td class="p-4">
          <div class="flex justify-center gap-2">
            <a href="view_employee.php?id=<?= $e['id']; ?>"
               class="flex items-center gap-1 px-3 py-1 rounded-lg bg-amber-200 text-amber-900 hover:bg-amber-900 hover:text-white transition"
               title="Detail">
               <img src="images/13.png" alt="Detail" class="w-4 h-4"> <!-- ganti dengan ikon detail kalau ada -->
               <span>Detail</span>
            </a>

            <a href="edit_employee.php?id=<?= $e['id']; ?>"
               class="flex items-center gap-1 px-3 py-1 rounded-lg bg-amber-200 text-amber-900 hover:bg-amber-900 hover:text-white transition"
               title="Edit">
               <img src="images/13.png" alt="Edit" class="w-4 h-4">
               <span>Edit</span>
            </a>

            <a href="delete_employee.php?id=<?= $e['id']; ?>"
               onclick="return confirm('Hapus data ini?')"
               class="flex items-center gap-1 px-3 py-1 rounded-lg bg-amber-200 text-amber-900 hover:bg-red-600 hover:text-white transition"
               title="Hapus">
               <img src="images/10.png" alt="Hapus" class="w-4 h-4">
               <span>Hapus</span>
            </a>
          </div>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

</main>
</body>
</html>
