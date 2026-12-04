<?php
function bersihkan($data) {
    return htmlspecialchars(trim($data));
}

$errors = [];
$sukses = false;
$nama   = "";
$email  = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = bersihkan($_POST['nama'] ?? "");
    $email = bersihkan($_POST['email'] ?? "");

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    } elseif (strlen($nama) < 3) {
        $errors[] = "Nama minimal 3 karakter.";
    }

    if (empty($email)) {
        $errors[] = "Email wajib diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (empty($errors)) {
        $sukses = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 9 - Code 4: Validasi & Keamanan Dasar</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 9 - Code 4: Validasi dan Sanitasi Input</h2>

  <div>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 rounded border border-red-200 border-l-4 border-l-red-600 bg-red-50 p-3 text-red-800">
        <strong>Terjadi Kesalahan:</strong>
        <ul class="ml-5 mt-1 list-disc">
          <?php foreach ($errors as $err): ?>
            <li><?= $err ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php elseif ($sukses): ?>
      <div class="mb-4 rounded border border-emerald-200 border-l-4 border-l-emerald-700 bg-emerald-50 p-3 text-emerald-900">
        &#10004; Data valid! Selamat datang, <strong><?= $nama ?></strong> (<?= $email ?>).
      </div>
    <?php endif; ?>

    <form class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm" action="" method="post">
      <label class="mb-1 block font-semibold" for="nama">Nama Lengkap:</label>
      <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" id="nama" name="nama" value="<?= $nama ?>">

      <label class="mb-1 block font-semibold" for="email">Alamat Email:</label>
      <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" id="email" name="email" value="<?= $email ?>">

      <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Kirim & Validasi</button>
    </form>
  </div>

  <p class="mt-4"><a class="text-emerald-800 underline hover:text-emerald-950" href="index.php">&larr; Kembali ke Menu Pertemuan 9</a></p>
  </main>
</body>
</html>
