<?php
function uji($nama, $aktual, $harapan) {
    return [
        "nama"    => $nama,
        "aktual"  => var_export($aktual, true),
        "harapan" => var_export($harapan, true),
        "lulus"   => ($aktual === $harapan),
    ];
}

$daftar_uji = [
    uji("strlen huruf biasa", strlen("Pemrograman"), 11),
    uji("strtoupper huruf kecil", strtoupper("php dasar"), "PHP DASAR"),
    uji("strtolower huruf besar", strtolower("PHP DASAR"), "php dasar"),
    uji("substr awal 0 panjang 4", substr("Pemrograman", 0, 4), "Pemr"),
    uji("substr negatif akhir", substr("Pemrograman", -3), "man"),
    uji("trim membuang spasi tepi", trim("  Halo  "), "Halo"),
    uji("str_replace ubah kata", str_replace("PHP", "Java", "Belajar PHP"), "Belajar Java"),
    uji("str_pad angka kiri", str_pad("7", 3, "0", STR_PAD_LEFT), "007"),
    // Demonstrasi UTF-8 multibyte: 'é' makan 2 byte
    uji("strlen UTF-8 vs mb_strlen", mb_strlen("Café"), 4),
    // Sengaja 1 test dibuat gagal sesuai poin modul untuk membuktikan validator FAIL
    uji("Simulasi Uji Gagal (demonstrasi)", strlen("Kopi"), 5),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Pertemuan 11 - Code 2: Program Penguji String</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-5xl">
  <h2 class="mb-3 text-2xl font-bold text-emerald-900">Pertemuan 11 - Code 2: Program Penguji Fungsi String (Unit Test Sederhana)</h2>
  <p class="mb-4 text-slate-600">Memvalidasi hasil fungsi string dengan operator perbandingan ketat <code>===</code> dan status PASS / FAIL.</p>

  <div class="overflow-x-auto rounded-lg border border-stone-300 bg-white">
  <table class="w-full border-collapse text-sm">
    <thead>
      <tr class="bg-stone-200 text-left">
        <th class="border border-stone-300 p-2">No</th>
        <th class="border border-stone-300 p-2">Kasus Uji</th>
        <th class="border border-stone-300 p-2">Nilai Aktual</th>
        <th class="border border-stone-300 p-2">Nilai Harapan</th>
        <th class="border border-stone-300 p-2">Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($daftar_uji as $idx => $u): ?>
        <tr>
          <td class="border border-stone-300 p-2"><?= $idx + 1 ?></td>
          <td class="border border-stone-300 p-2"><strong><?= htmlspecialchars($u['nama']) ?></strong></td>
          <td class="border border-stone-300 p-2"><code><?= htmlspecialchars($u['aktual']) ?></code></td>
          <td class="border border-stone-300 p-2"><code><?= htmlspecialchars($u['harapan']) ?></code></td>
          <td class="border border-stone-300 p-2 text-center font-bold <?= $u['lulus'] ? 'bg-emerald-100 text-emerald-900' : 'bg-rose-100 text-rose-900' ?>">
            <?= $u['lulus'] ? 'PASS &#10004;' : 'FAIL &#10008;' ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  </div>

  <p class="mt-5"><a class="text-emerald-800 underline" href="index.php">&larr; Kembali ke Menu Pertemuan 11</a></p>
  </main>
</body>
</html>
