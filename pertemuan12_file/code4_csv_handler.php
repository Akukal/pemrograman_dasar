<?php
$file = __DIR__ . "/peserta.csv";
$pesan_sukses = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? '');
    $nama    = trim($_POST['nama'] ?? '');
    $jurusan = trim($_POST['jurusan'] ?? '');

    if (!empty($nim) && !empty($nama) && !empty($jurusan)) {
        // Tulis menggunakan fputcsv
        $f = fopen($file, "a");
        if ($f !== false) {
            flock($f, LOCK_EX);
            fputcsv($f, [$nim, $nama, $jurusan]);
            flock($f, LOCK_UN);
            fclose($f);
            $pesan_sukses = "Data $nama berhasil disimpan ke format CSV!";
        }
    }
}

// Baca dengan fgetcsv
$peserta = [];
if (file_exists($file)) {
    $f = fopen($file, "r");
    if ($f !== false) {
        while (($row = fgetcsv($f)) !== false) {
            if (!empty($row[0])) {
                $peserta[] = $row;
            }
        }
        fclose($f);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 12 - Penyimpanan CSV</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-3xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 12: Penyimpanan CSV (fputcsv & fgetcsv)</h2>

  <?php if ($pesan_sukses): ?>
    <div class="mb-4 rounded border border-emerald-200 bg-emerald-50 p-3 text-emerald-900">&#10004; <?= htmlspecialchars($pesan_sukses) ?></div>
  <?php endif; ?>

  <form class="mb-5 rounded-lg border border-stone-300 bg-white p-5 shadow-sm" action="" method="post">
    <label class="mb-1 block font-semibold">NIM:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nim" required placeholder="Contoh: E41262463">

    <label class="mb-1 block font-semibold">Nama Mahasiswa:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nama" required placeholder="Contoh: Sultan Radi">

    <label class="mb-1 block font-semibold">Jurusan:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="jurusan" required placeholder="Contoh: Teknik Informatika">

    <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Tambah ke CSV</button>
  </form>

  <h3 class="mb-3 text-lg font-bold text-emerald-900">Isi Berkas peserta.csv:</h3>
  <div class="overflow-x-auto rounded-lg border border-stone-300 bg-white">
  <table class="w-full border-collapse">
    <thead>
      <tr>
        <th class="border border-stone-300 bg-stone-200 p-2 text-left">NIM</th>
        <th class="border border-stone-300 bg-stone-200 p-2 text-left">Nama</th>
        <th class="border border-stone-300 bg-stone-200 p-2 text-left">Jurusan</th>
      </tr>
    </thead>
    <tbody>
      <?php if (empty($peserta)): ?>
        <tr><td class="border border-stone-300 p-2 text-center" colspan="3">Belum ada data di CSV.</td></tr>
      <?php else: ?>
        <?php foreach ($peserta as $p): ?>
          <tr>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($p[0]) ?></td>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($p[1]) ?></td>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($p[2]) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
    </tbody>
  </table>
  </div>

  <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 12</a></p>
  </main>
</body>
</html>
