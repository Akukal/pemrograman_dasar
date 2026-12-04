<?php
$file   = __DIR__ . "/bukutamu.txt";
$errors = [];
$nama   = "";
$pesan  = "";

// Proses POST Form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = trim($_POST['nama'] ?? "");
    $pesan = trim($_POST['pesan'] ?? "");

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    } elseif (mb_strlen($nama) > 50) {
        $errors[] = "Nama maksimal 50 karakter.";
    }

    if (empty($pesan)) {
        $errors[] = "Pesan wajib diisi.";
    } elseif (mb_strlen($pesan) > 250) {
        $errors[] = "Pesan maksimal 250 karakter.";
    }

    if (empty($errors)) {
        // Sanitisasi karakter pemisah '|' dan newline agar struktur file tidak rusak
        $namaAman  = str_replace(["|", "", "
"], " ", $nama);
        $pesanAman = str_replace(["|", "", "
"], " ", $pesan);
        $baris = date("d/m/Y H:i") . "|" . $namaAman . "|" . $pesanAman . PHP_EOL;

        $f = fopen($file, "a");
        if ($f === false) {
            $errors[] = "Gagal membuka file bukutamu.txt untuk menulis.";
        } else {
            flock($f, LOCK_EX);
            fwrite($f, $baris);
            flock($f, LOCK_UN);
            fclose($f);
            // Reset isian setelah sukses
            $nama = $pesan = "";
        }
    }
}

// Membaca daftar buku tamu
$entri = [];
if (file_exists($file)) {
    $f = fopen($file, "r");
    if ($f !== false) {
        while (($baris = fgets($f)) !== false) {
            $bagian = explode("|", trim($baris), 3);
            if (count($bagian) === 3) {
                $entri[] = $bagian;
            }
        }
        fclose($f);
    }
}
$entri = array_reverse($entri); // Entri terbaru di urutan teratas
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 12 - Code 4: Buku Tamu Berbasis File</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-2xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 12 - Code 4: Aplikasi Buku Tamu (File Storage)</h2>

  <?php if (!empty($errors)): ?>
    <div class="mb-4 rounded border border-rose-200 border-l-4 border-l-rose-600 bg-rose-50 p-3 text-rose-900">
      <?php foreach ($errors as $e): ?>
        <div>&bull; <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form class="mb-6 rounded-lg border border-stone-300 bg-white p-5 shadow-sm" action="" method="post">
    <label class="mb-1 block font-semibold">Nama Anda:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required>

    <label class="mb-1 block font-semibold">Pesan / Komentar:</label>
    <textarea class="mb-3 w-full rounded border border-stone-300 px-3 py-2" name="pesan" rows="3" required><?= htmlspecialchars($pesan) ?></textarea>

    <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Kirim Pesan Buku Tamu</button>
  </form>

  <h3 class="mb-3 text-lg font-bold text-emerald-900">Daftar Pesan Masuk (<?= count($entri) ?> entri):</h3>
  <?php if (empty($entri)): ?>
    <p><em>Belum ada catatan buku tamu. Silakan isi formulir di atas.</em></p>
  <?php else: ?>
    <?php foreach ($entri as $e): ?>
      <div class="mb-3 rounded border border-stone-300 border-l-4 border-l-emerald-700 bg-white p-4">
        <span class="text-sm text-slate-500">[<?= htmlspecialchars($e[0]) ?>]</span>
        <strong><?= htmlspecialchars($e[1]) ?></strong> berkata:
        <div class="mt-1"><?= nl2br(htmlspecialchars($e[2])) ?></div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

  <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 12</a></p>
  </main>
</body>
</html>
