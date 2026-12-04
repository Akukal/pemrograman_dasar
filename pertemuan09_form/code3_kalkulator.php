<?php
$hasil = "";
$a = "";
$b = "";
$op = "+";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a  = (float) ($_POST['angka1'] ?? 0);
    $b  = (float) ($_POST['angka2'] ?? 0);
    $op = $_POST['operator'] ?? '+';

    switch ($op) {
        case '+': $hasil = $a + $b; break;
        case '-': $hasil = $a - $b; break;
        case '*': $hasil = $a * $b; break;
        case '/':
            $hasil = ($b != 0) ? ($a / $b) : "Tidak bisa dibagi nol";
            break;
        default:
            $hasil = "Operator tidak valid";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 9 - Code 3: Kalkulator Satu File</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 9 - Code 3: Proses dalam Satu File (Kalkulator)</h2>
  <div class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm">
    <!-- action kosong mengarah ke file ini sendiri -->
    <form action="" method="post">
      <label class="mb-1 block font-semibold">Angka Pertama:</label>
      <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="number" step="any" name="angka1" value="<?= htmlspecialchars((string)$a) ?>" required>

      <label class="mb-1 block font-semibold">Operator:</label>
      <select class="mb-3 w-full rounded border border-stone-300 bg-white px-3 py-2" name="operator">
        <option value="+" <?= ($op === '+') ? 'selected' : '' ?>>+ (Tambah)</option>
        <option value="-" <?= ($op === '-') ? 'selected' : '' ?>>- (Kurang)</option>
        <option value="*" <?= ($op === '*') ? 'selected' : '' ?>>* (Kali)</option>
        <option value="/" <?= ($op === '/') ? 'selected' : '' ?>>/ (Bagi)</option>
      </select>

      <label class="mb-1 block font-semibold">Angka Kedua:</label>
      <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="number" step="any" name="angka2" value="<?= htmlspecialchars((string)$b) ?>" required>

      <button class="w-full rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Hitung</button>
    </form>

    <?php if ($hasil !== ""): ?>
      <div class="mt-4 rounded border border-emerald-200 bg-emerald-50 p-3 font-semibold text-emerald-900">
        Hasil: <?= htmlspecialchars((string)$hasil) ?>
      </div>
    <?php endif; ?>
  </div>

  <p class="mt-4"><a class="text-emerald-800 underline hover:text-emerald-950" href="index.php">&larr; Kembali ke Menu Pertemuan 9</a></p>
  </main>
</body>
</html>
