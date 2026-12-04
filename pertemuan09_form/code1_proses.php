<?php
// Tangani baik POST maupun GET untuk pengujian perbandingan
$metode = $_SERVER['REQUEST_METHOD'];
$data   = ($metode === 'POST') ? $_POST : $_GET;

$nama  = $data['nama'] ?? '';
$umur  = (int) ($data['umur'] ?? 0);
$email = $data['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Proses 1</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Data Diterima (Metode: <?= htmlspecialchars($metode) ?>)</h2>
  <div class="rounded-lg border border-stone-300 border-l-4 border-l-emerald-700 bg-white p-5 shadow-sm">
    <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
    <p><strong>Umur:</strong> <?= $umur ?> tahun</p>
    <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
    <p><strong>Status:</strong> <?= ($umur >= 17) ? "Dewasa" : "Di bawah umur" ?></p>
  </div>

  <h3 class="mb-2 mt-5 text-lg font-bold">Raw Array Dump:</h3>
  <pre class="overflow-x-auto rounded bg-slate-800 p-4 text-sm text-stone-100"><?php var_dump($data); ?></pre>

  <p class="mt-5"><a class="text-emerald-800 underline" href="code1_form.html">&larr; Isi Form Lagi</a> | <a class="text-emerald-800 underline" href="index.php">Menu Utama</a></p>
  </main>
</body>
</html>
