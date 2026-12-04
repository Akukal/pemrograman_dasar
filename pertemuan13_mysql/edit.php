<?php
require_once "koneksi.php";

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? "", FILTER_VALIDATE_INT);
if ($id === false) {
    exit("ID Mahasiswa tidak valid.");
}

$errors = [];

// Proses Simpan Update (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nim     = trim($_POST['nim'] ?? "");
    $nama    = trim($_POST['nama'] ?? "");
    $jurusan = trim($_POST['jurusan'] ?? "");

    if (empty($nim)) {
        $errors[] = "NIM wajib diisi.";
    }
    if (empty($nama)) {
        $errors[] = "Nama wajib diisi.";
    }
    if (empty($jurusan)) {
        $errors[] = "Jurusan wajib dipilih.";
    }

    if (empty($errors)) {
        try {
            $sql  = "UPDATE mahasiswa SET nim = ?, nama = ?, jurusan = ? WHERE id = ?";
            $stmt = mysqli_prepare($koneksi, $sql);
            mysqli_stmt_bind_param($stmt, "sssi", $nim, $nama, $jurusan, $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            header("Location: index.php?pesan=ubah");
            exit;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $errors[] = "NIM sudah terdaftar pada mahasiswa lain.";
            } else {
                error_log($e->getMessage());
                $errors[] = "Data gagal diperbarui.";
            }
        }
    }
}

// Ambil data yang ada di database untuk mengisi nilai formulir
$sql  = "SELECT nim, nama, jurusan FROM mahasiswa WHERE id = ?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);
$data  = mysqli_fetch_assoc($hasil);
mysqli_stmt_close($stmt);

if (!$data) {
    exit("Data mahasiswa tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Edit Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Edit Data Mahasiswa</h2>

  <?php if (!empty($errors)): ?>
    <div class="mb-4 rounded border border-rose-200 border-l-4 border-l-rose-600 bg-rose-50 p-3 text-rose-900">
      <?php foreach ($errors as $e): ?>
        <div>&bull; <?= htmlspecialchars($e) ?></div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <form class="rounded-lg border border-stone-300 bg-white p-5 shadow-sm" action="" method="post">
    <!-- ID dikirim lewat hidden field -->
    <input type="hidden" name="id" value="<?= $id ?>">

    <label class="mb-1 block font-semibold">NIM:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>

    <label class="mb-1 block font-semibold">Nama Lengkap:</label>
    <input class="mb-3 w-full rounded border border-stone-300 px-3 py-2" type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

    <label class="mb-1 block font-semibold">Jurusan:</label>
    <select class="mb-3 w-full rounded border border-stone-300 bg-white px-3 py-2" name="jurusan" required>
      <option value="Informatika" <?= ($data['jurusan'] === 'Informatika') ? 'selected' : '' ?>>Informatika</option>
      <option value="Sistem Informasi" <?= ($data['jurusan'] === 'Sistem Informasi') ? 'selected' : '' ?>>Sistem Informasi</option>
      <option value="Teknik Komputer" <?= ($data['jurusan'] === 'Teknik Komputer') ? 'selected' : '' ?>>Teknik Komputer</option>
    </select>

    <button class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white hover:bg-emerald-900" type="submit">Perbarui Data</button>
    <a class="ml-3 text-emerald-800 underline" href="index.php">Batal</a>
  </form>
  </main>
</body>
</html>
