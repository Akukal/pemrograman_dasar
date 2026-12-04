<?php
$pesanan = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama    = htmlspecialchars(trim($_POST['nama'] ?? ''));
    $menu    = htmlspecialchars($_POST['menu'] ?? '');
    $pedas   = htmlspecialchars($_POST['pedas'] ?? 'Sedang');
    $topping = $_POST['topping'] ?? [];

    $pesanan = [
        'nama'    => $nama,
        'menu'    => $menu,
        'pedas'   => $pedas,
        'topping' => array_map('htmlspecialchars', $topping)
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Latihan Mini - Pemesanan Makanan</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Latihan Mini: Form Pemesanan Makanan</h2>

  <div class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
    <form class="space-y-4" action="" method="post">
      <div>
        <label class="mb-1 block font-semibold" for="nama">Nama Pemesan:</label>
        <input class="w-full rounded border border-stone-300 px-3 py-2" type="text" id="nama" name="nama" required placeholder="Contoh: Budi">
      </div>

      <div>
        <label class="mb-1 block font-semibold">Pilihan Menu:</label>
        <select class="w-full rounded border border-stone-300 bg-white px-3 py-2" name="menu" required>
          <option value="">-- Pilih Makanan --</option>
          <option value="Nasi Goreng Spesial">Nasi Goreng Spesial</option>
          <option value="Mie Ayam Bakso">Mie Ayam Bakso</option>
          <option value="Ayam Geprek Sambal Korek">Ayam Geprek Sambal Korek</option>
        </select>
      </div>

      <div>
        <label class="mb-1 block font-semibold">Tingkat Pedas:</label>
        <label class="mr-3"><input type="radio" name="pedas" value="Tidak Pedas"> Level 0</label>
        <label class="mr-3"><input type="radio" name="pedas" value="Sedang" checked> Sedang</label>
        <label><input type="radio" name="pedas" value="Pedas Ekstrem"> Pedas Ekstrem</label>
      </div>

      <div>
        <label class="mb-1 block font-semibold">Topping Tambahan (Checkbox Jamak):</label>
        <label class="block"><input type="checkbox" name="topping[]" value="Telur Dadar"> Telur Dadar</label>
        <label class="block"><input type="checkbox" name="topping[]" value="Keju Mozzarella"> Keju Mozzarella</label>
        <label class="block"><input type="checkbox" name="topping[]" value="Kerupuk Ekstra"> Kerupuk Ekstra</label>
      </div>

      <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Pesan Sekarang</button>
    </form>

    <?php if ($pesanan): ?>
      <div class="mt-5 rounded border border-emerald-200 bg-emerald-50 p-4">
        <h3 class="mb-3 text-lg font-bold text-emerald-900">Ringkasan Pesanan:</h3>
        <p><strong>Pemesan:</strong> <?= $pesanan['nama'] ?></p>
        <p><strong>Menu:</strong> <?= $pesanan['menu'] ?></p>
        <p><strong>Level Pedas:</strong> <?= $pesanan['pedas'] ?></p>
        <p><strong>Topping:</strong> <?= !empty($pesanan['topping']) ? implode(", ", $pesanan['topping']) : "-" ?></p>
      </div>
    <?php endif; ?>
  </div>

  <p class="mt-4"><a class="text-emerald-800 underline hover:text-emerald-950" href="index.php">&larr; Kembali ke Menu Pertemuan 9</a></p>
  </main>
</body>
</html>
