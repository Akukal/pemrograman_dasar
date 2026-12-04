<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: code2_form.html");
    exit;
}

$nama   = $_POST['nama'] ?? '-';
$gender = $_POST['gender'] ?? "Tidak dipilih";
$prodi  = $_POST['prodi'] ?? "Tidak dipilih";
$hobi   = $_POST['hobi'] ?? [];            // array
$setuju = isset($_POST['setuju']);         // boolean true/false
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Hasil Proses 2</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Data Pendaftaran Diterima</h2>
  <div class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
    <p><strong>Nama:</strong> <?= htmlspecialchars($nama) ?></p>
    <p><strong>Gender:</strong> <?= htmlspecialchars($gender) ?></p>
    <p><strong>Program Studi:</strong> <?= htmlspecialchars($prodi) ?></p>
    <p><strong>Hobi:</strong>
      <?php if (count($hobi) > 0): ?>
        <?= htmlspecialchars(implode(", ", $hobi)) ?>
        <ul>
          <?php foreach ($hobi as $h): ?>
            <li><?= htmlspecialchars($h) ?></li>
          <?php endforeach; ?>
        </ul>
      <?php else: ?>
        <em>Tidak ada hobi yang dipilih</em>
      <?php endif; ?>
    </p>
    <p><strong>Persetujuan:</strong> <?= $setuju ? "Sudah disetujui &#10004;" : "Belum disetujui &#10008;" ?></p>
  </div>

  <h3 class="mb-2 mt-5 text-lg font-bold">print_r($_POST['hobi']):</h3>
  <pre class="overflow-x-auto rounded bg-slate-800 p-4 text-sm text-stone-100"><?php print_r($hobi); ?></pre>

  <p class="mt-5"><a class="text-emerald-800 underline" href="code2_form.html">&larr; Kembali Isi Form</a> | <a class="text-emerald-800 underline" href="index.php">Menu Utama</a></p>
  </main>
</body>
</html>
