<?php
require_once "koneksi.php";

$pesan = $_GET['pesan'] ?? '';

// Ambil data mahasiswa
$sql   = "SELECT id, nim, nama, jurusan FROM mahasiswa ORDER BY id ASC";
$hasil = mysqli_query($koneksi, $sql);
$total = mysqli_num_rows($hasil);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 13 - CRUD Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-5xl">
  <h2 class="mb-5 text-2xl font-bold text-emerald-900">Pertemuan 13: CRUD Data Mahasiswa (PHP & MySQL Prepared Statement)</h2>

  <?php if ($pesan === 'tambah'): ?>
    <div class="mb-4 rounded border border-emerald-200 border-l-4 border-l-emerald-700 bg-emerald-50 p-3 text-emerald-900">&#10004; Data mahasiswa berhasil ditambahkan!</div>
  <?php elseif ($pesan === 'ubah'): ?>
    <div class="mb-4 rounded border border-emerald-200 border-l-4 border-l-emerald-700 bg-emerald-50 p-3 text-emerald-900">&#10004; Data mahasiswa berhasil diperbarui!</div>
  <?php elseif ($pesan === 'hapus'): ?>
    <div class="mb-4 rounded border border-emerald-200 border-l-4 border-l-emerald-700 bg-emerald-50 p-3 text-emerald-900">&#10004; Data mahasiswa berhasil dihapus!</div>
  <?php endif; ?>

  <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <div>Total Data: <strong><?= $total ?></strong> mahasiswa</div>
    <a href="tambah.php" class="rounded bg-emerald-800 px-4 py-2 font-semibold text-white no-underline hover:bg-emerald-900">+ Tambah Mahasiswa</a>
  </div>

  <?php if ($total === 0): ?>
    <p><em>Belum ada data mahasiswa dalam tabel.</em></p>
  <?php else: ?>
    <div class="overflow-x-auto rounded-lg border border-stone-300 bg-white">
    <table class="w-full border-collapse">
      <thead>
        <tr class="bg-stone-200">
          <th class="border border-stone-300 p-2 text-left" width="40">No</th>
          <th class="border border-stone-300 p-2 text-left">NIM</th>
          <th class="border border-stone-300 p-2 text-left">Nama</th>
          <th class="border border-stone-300 p-2 text-left">Jurusan</th>
          <th class="border border-stone-300 p-2 text-left" width="150">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($m = mysqli_fetch_assoc($hasil)): ?>
          <tr>
            <td class="border border-stone-300 p-2"><?= $no++ ?></td>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($m['nim']) ?></td>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($m['nama']) ?></td>
            <td class="border border-stone-300 p-2"><?= htmlspecialchars($m['jurusan']) ?></td>
            <td class="border border-stone-300 p-2">
              <a href="edit.php?id=<?= $m['id'] ?>" class="mr-1 rounded bg-amber-600 px-2 py-1 text-sm text-white no-underline hover:bg-amber-700">Edit</a>
              <form action="hapus.php" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus <?= htmlspecialchars($m['nama']) ?>?');">
                <input type="hidden" name="id" value="<?= $m['id'] ?>">
                <button type="submit" class="rounded bg-rose-700 px-2 py-1 text-sm text-white hover:bg-rose-800">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    </div>
  <?php endif; ?>

  <p class="mt-6"><a class="text-emerald-800 underline" href="../index.html">&larr; Kembali ke Beranda Utama Pemdas</a></p>
  </main>
</body>
</html>
