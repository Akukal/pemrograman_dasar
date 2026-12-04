<?php
$file   = __DIR__ . "/counter.txt";
$jumlah = 0;

// 1. Baca angka lama jika file ada
if (file_exists($file)) {
    $f = fopen($file, "r");
    if ($f !== false) {
        $isi = fread($f, 20);
        $jumlah = (int) $isi;
        fclose($f);
    }
}

// 2. Tambah kunjungan
$jumlah++;

// 3. Tulis ulang memakai mode w (dengan lock flock untuk mencegah race condition)
$f = fopen($file, "w");
if ($f !== false) {
    flock($f, LOCK_EX);
    fwrite($f, (string) $jumlah);
    flock($f, LOCK_UN);
    fclose($f);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 12 - Code 3: Counter Pengunjung</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 text-center font-sans text-slate-800">
  <main class="mx-auto max-w-lg">
  <div class="inline-block rounded-xl border-2 border-stone-300 bg-white px-8 py-7 shadow-sm">
    <h2 class="mb-2 text-2xl font-bold text-emerald-900">Counter Pengunjung Web</h2>
    <p>Data tersimpan persisten di berkas <code>counter.txt</code>:</p>
    <div class="my-3 text-5xl font-bold text-emerald-800"><?= $jumlah ?></div>
    <p>Anda adalah pengunjung ke-<strong><?= $jumlah ?></strong>.</p>
    <button class="rounded bg-emerald-800 px-4 py-2 text-white hover:bg-emerald-900" onclick="location.reload();">Refresh Halaman (+1)</button>
  </div>

  <p class="mt-6"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 12</a></p>
  </main>
</body>
</html>
