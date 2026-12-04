<?php
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 11 - Code 1: String Dasar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-3xl rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
    <h3 class="mb-4 text-xl font-bold text-emerald-900">Pertemuan 11 - Code 1: Demonstrasi strlen(), Case, dan substr()</h3>

    <h4 class="mb-2 mt-4 font-bold">1. Manipulasi Spasi & Huruf</h4>
    <?php
    $kalimat = "  Belajar PHP Itu Seru  ";
    ?>
    <p>String asli: <code>"<?= $kalimat ?>"</code></p>
    <div class="mb-4 rounded border-l-4 border-emerald-700 bg-stone-100 p-3 font-mono text-sm">
      Panjang asli strlen($kalimat): <strong><?= strlen($kalimat) ?></strong> byte/karakter<br>
      Setelah trim() strlen(trim($kalimat)): <strong><?= strlen(trim($kalimat)) ?></strong> byte/karakter<br>
      strtoupper($kalimat): <strong><?= strtoupper($kalimat) ?></strong><br>
      strtolower(trim($kalimat)): <strong><?= strtolower(trim($kalimat)) ?></strong>
    </div>

    <h4 class="mb-2 mt-4 font-bold">2. Pemotongan String dengan substr()</h4>
    <?php
    $kode = "INF-2026-0042";
    ?>
    <p>Kode: <code><?= $kode ?></code></p>
    <div class="mb-4 rounded border-l-4 border-emerald-700 bg-stone-100 p-3 font-mono text-sm">
      substr($kode, 0, 3) &rarr; Jurusan: <strong><?= substr($kode, 0, 3) ?></strong><br>
      substr($kode, 4, 4) &rarr; Angkatan: <strong><?= substr($kode, 4, 4) ?></strong><br>
      substr($kode, -4)   &rarr; No Urut: <strong><?= substr($kode, -4) ?></strong><br>
      substr($kode, 4)    &rarr; Dari index 4: <strong><?= substr($kode, 4) ?></strong>
    </div>

    <h4 class="mb-2 mt-4 font-bold">3. Fungsi Pendukung Lainnya</h4>
    <div class="mb-4 rounded border-l-4 border-emerald-700 bg-stone-100 p-3 font-mono text-sm">
      str_replace: <?= str_replace("PHP", "Web Modern", "Belajar PHP") ?><br>
      str_contains: <?= str_contains("Belajar PHP", "PHP") ? "Ditemukan (true)" : "Tidak ada" ?><br>
      str_pad (Nomor Urut 7 digit 3 angka): <?= str_pad("7", 3, "0", STR_PAD_LEFT) ?><br>
      explode & implode: <?= implode(" - ", explode(" ", "Politeknik Negeri Jember")) ?>
    </div>

    <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 11</a></p>
  </main>
</body>
</html>
