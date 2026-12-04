<?php
$errors = [];
$hasil  = null;
$teks   = $_POST['teks'] ?? "Belajar Pemrograman PHP Dasar";
$mulai  = $_POST['mulai'] ?? "0";
$panjang = $_POST['panjang'] ?? "7";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teks = trim($_POST['teks'] ?? "");

    // 1. Validasi teks
    if ($teks === "") {
        $errors[] = "Teks wajib diisi.";
    } elseif (mb_strlen($teks) > 200) {
        $errors[] = "Teks maksimal 200 karakter.";
    }

    // 2. Validasi index mulai dan panjang
    if (!filter_var($mulai, FILTER_VALIDATE_INT) && $mulai !== "0") {
        $errors[] = "Posisi awal harus berupa bilangan bulat.";
    }
    if (!filter_var($panjang, FILTER_VALIDATE_INT) && $panjang !== "") {
        $errors[] = "Panjang potongan harus berupa bilangan bulat.";
    }

    if (empty($errors)) {
        $m = (int) $mulai;
        $p = ($panjang === "") ? null : (int) $panjang;

        $potongan = ($p !== null) ? substr($teks, $m, $p) : substr($teks, $m);

        $hasil = [
            "Teks Asli"                   => $teks,
            "Jumlah Byte (strlen)"        => strlen($teks),
            "Jumlah Karakter (mb_strlen)" => mb_strlen($teks),
            "Huruf Besar (strtoupper)"    => strtoupper($teks),
            "Huruf Kecil (strtolower)"    => strtolower($teks),
            "Potongan substr($m, " . ($p ?? 'akhir') . ")" => $potongan,
            "Balik String (strrev)"       => strrev($teks),
            "Jumlah Kata (str_word_count)" => str_word_count($teks),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 11 - Code 3: Analisis Teks</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-3xl">
    <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 11 - Code 3: Program Penganalisis Teks Interaktif</h2>

    <?php if (!empty($errors)): ?>
      <div class="mb-4 rounded border border-rose-200 border-l-4 border-l-rose-600 bg-rose-50 p-3 text-rose-900">
        <?php foreach ($errors as $e): ?>
          <div>&bull; <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <div class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
      <form action="" method="post">
        <label class="mb-1 block font-semibold">Masukkan Teks:</label>
        <textarea class="mb-3 w-full rounded border border-stone-300 px-3 py-2" name="teks" rows="3" required><?= htmlspecialchars($teks) ?></textarea>

        <div class="mt-2 grid grid-cols-1 gap-4 sm:grid-cols-2">
          <div>
            <label class="mb-1 block font-semibold">Indeks Awal (Mulai):</label>
            <input class="w-full rounded border border-stone-300 px-3 py-2" type="text" name="mulai" value="<?= htmlspecialchars((string)$mulai) ?>">
          </div>
          <div>
            <label class="mb-1 block font-semibold">Panjang Karakter:</label>
            <input class="w-full rounded border border-stone-300 px-3 py-2" type="text" name="panjang" value="<?= htmlspecialchars((string)$panjang) ?>">
          </div>
        </div>

        <button class="mt-4 rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Analisis String Sekarang</button>
      </form>
    </div>

    <?php if ($hasil): ?>
      <div class="mt-5 rounded-lg border border-stone-300 bg-white p-5">
        <h3 class="mb-3 text-lg font-bold text-emerald-900">Hasil Analisis:</h3>
        <?php foreach ($hasil as $label => $val): ?>
          <div class="flex flex-col justify-between gap-1 border-b border-stone-200 py-2 sm:flex-row">
            <span><strong><?= htmlspecialchars($label) ?>:</strong></span>
            <span><code><?= htmlspecialchars((string)$val) ?></code></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 11</a></p>
  </main>
</body>
</html>
