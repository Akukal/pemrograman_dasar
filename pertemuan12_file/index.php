<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Materi Pertemuan 12 - File Handling</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-stone-100 px-4 py-8 font-sans text-slate-800">
  <main class="mx-auto max-w-3xl">
  <h1 class="mb-2 border-b-2 border-stone-300 pb-3 text-3xl font-bold text-emerald-900">Pertemuan 12: File Handling di PHP</h1>
  <p class="mb-5 text-slate-600">Daftar implementasi kode sesuai modul presentasi:</p>
  <ul class="grid gap-3">
    <li class="overflow-hidden rounded-lg border border-stone-300 bg-white">
      <a class="block p-4 font-semibold text-emerald-800 hover:bg-emerald-50" href="code1_dasar_file.php">
        Code 1 & 2: Dasar File I/O (fopen, fwrite, fread, fgets, fclose)
        <span class="mt-1 block text-sm font-normal text-slate-600">Praktik mode <code>w</code> (write), mode <code>a</code> (append), dan pembacaan stream.</span>
      </a>
    </li>
    <li class="overflow-hidden rounded-lg border border-stone-300 bg-white">
      <a class="block p-4 font-semibold text-emerald-800 hover:bg-emerald-50" href="code2_counter.php">
        Code 3: Counter Pengunjung Persisten
        <span class="mt-1 block text-sm font-normal text-slate-600">Penyimpanan hit count pengunjung ke berkas <code>counter.txt</code> dengan file locking.</span>
      </a>
    </li>
    <li class="overflow-hidden rounded-lg border border-stone-300 bg-white">
      <a class="block p-4 font-semibold text-emerald-800 hover:bg-emerald-50" href="code3_bukutamu.php">
        Code 4: Aplikasi Buku Tamu Sederhana
        <span class="mt-1 block text-sm font-normal text-slate-600">Penyimpanan pesan berformat delimited pipe (<code>|</code>) dan pembacaan terbalik (LIFO).</span>
      </a>
    </li>
    <li class="overflow-hidden rounded-lg border border-stone-300 bg-white">
      <a class="block p-4 font-semibold text-emerald-800 hover:bg-emerald-50" href="code4_csv_handler.php">
        Studi Kasus CSV: fputcsv & fgetcsv
        <span class="mt-1 block text-sm font-normal text-slate-600">Ekspor dan impor data terstruktur tabular ke berkas <code>peserta.csv</code>.</span>
      </a>
    </li>
  </ul>
  <p class="mt-6"><a class="text-emerald-800 underline hover:text-emerald-950" href="../index.html">&larr; Kembali ke Beranda Utama Pemdas</a></p>
  </main>
</body>
</html>
