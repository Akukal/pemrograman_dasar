<?php
$file = __DIR__ . "/catatan.txt";

// 1. Tulis ke file (mode w: overwrite)
$f = fopen($file, "w");
if ($f === false) {
    exit("Gagal membuka file untuk ditulis.");
}
$jumlah = fwrite($f, "Belajar PHP itu seru." . PHP_EOL);
fwrite($f, "File handling dimulai hari ini." . PHP_EOL);
fclose($f);

// 2. Tambah di akhir file (mode a: append)
$f = fopen($file, "a");
if ($f !== false) {
    fwrite($f, "Baris tambahan ditambahkan via mode a." . PHP_EOL);
    fclose($f);
}

// 3. Baca seluruh isi (mode r) menggunakan fread
$f = fopen($file, "r");
$ukuran = filesize($file);
$isi_semua = ($ukuran > 0) ? fread($f, $ukuran) : "";
fclose($f);

// 4. Baca baris demi baris menggunakan fgets
$baris_list = [];
$f = fopen($file, "r");
if ($f !== false) {
    while (($baris = fgets($f)) !== false) {
        $baris_list[] = trim($baris);
    }
    fclose($f);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 12 - Code 1: Dasar File Handling</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-3xl rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
    <h2 class="mb-4 text-2xl font-bold text-emerald-900">Pertemuan 12 - Code 1 & 2: fopen, fwrite, fread, fgets, fclose</h2>
    <p>File target: <code><?= htmlspecialchars($file) ?></code></p>
    <p>Status tulis baris pertama: <strong><?= $jumlah ?> byte</strong> berhasil ditulis.</p>

    <h3>1. Hasil Baca Seluruh Isi (fread):</h3>
    <pre class="overflow-x-auto rounded bg-slate-800 p-4 text-sm text-stone-100"><?= htmlspecialchars($isi_semua) ?></pre>

    <h3 class="mb-2 mt-4 text-lg font-bold">2. Hasil Baca Baris demi Baris (fgets loop):</h3>
    <ol class="mb-4 list-decimal pl-6">
      <?php foreach ($baris_list as $b): ?>
        <li><?= htmlspecialchars($b) ?></li>
      <?php endforeach; ?>
    </ol>

    <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 12</a></p>
  </main>
</body>
</html>
