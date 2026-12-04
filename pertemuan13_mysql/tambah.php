<?php
require_once "koneksi.php";

$errors  = [];
$nim     = "";
$nama    = "";
$jurusan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? "");
    $nama    = trim($_POST['nama'] ?? "");
    $jurusan = trim($_POST['jurusan'] ?? "");

    // Validasi
    if (empty($nim)) {
        $errors[] = "NIM wajib diisi.";
    } elseif (!preg_match("/^(?=.*[a-zA-Z])(?=.*\d)[a-zA-Z  0-9]+$/", ($nim))) {
        $errors[] = "NIM harus berupa kombinasi angka dan huruf.";
    }

    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    }

    if (empty($jurusan)) {
        $errors[] = "Jurusan wajib dipilih.";
    }

    if (empty($errors)) {
        try {
            // Prepared statement untuk mencegah SQL Injection
            $sql  = "INSERT INTO mahasiswa (nim, nama, jurusan) VALUES (?, ?, ?)";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sss", $nim, $nama, $jurusan);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=tambah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar. Gunakan NIM yang lain.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Terjadi kesalahan internal, data gagal disimpan.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Tambah Mahasiswa Baru</h2>

  <?php if (!empty($errors)): ?>
    <div class="mb-4 rounded border border-rose-200 border-l-4 border-l-rose-600 bg-rose-50 p-3 text-rose-900">
      <?php foreach ($errors as $e): ?>
        <div>&bull; <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm" action="" method="post">
    <label class="mb-1 block font-semibold">NIM:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nim" value="<?= htmlspecialchars($nim) ?>" required placeholder="Contoh: 20260004">

    <label class="mb-1 block font-semibold">Nama Lengkap:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nama" value="<?= htmlspecialchars($nama) ?>" required placeholder="Contoh: Sultan Radi">

    <label class="mb-1 block font-semibold">Jurusan:</label>
    <select class="mb-3 w-full rounded border border-stone-300 bg-white px-3 py-2" name="jurusan" required>
      <option value="">-- Pilih Jurusan --</option>
      <option value="Informatika" <?= ($jurusan === 'Informatika') ? 'selected' : '' ?>>Informatika</option>
      <option value="Sistem Informasi" <?= ($jurusan === 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi</option>
      <option value="Teknik Komputer" <?= ($jurusan === 'Teknik Komputer') ? 'selected' : '' ?>>Teknik Komputer</option>
    </select>

    <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Simpan Mahasiswa</button>
    <a class="ml-3 text-emerald-800 underline" href="index.php">Batal</a>
  </form>
  </main>
</body>
</html>
