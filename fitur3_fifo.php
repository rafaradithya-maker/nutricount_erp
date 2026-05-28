<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

// Jika formulir tambah barang dikirim
if(isset($_POST['add_stock'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_bahan']);
    $tanggal = $_POST['tanggal_masuk'];
    $status = "Staging Antrean";
    
    $conn->query("INSERT INTO fifo_stock (nama_bahan, tanggal_masuk, status) VALUES ('$nama', '$tanggal', '$status')");
    $conn->query("INSERT INTO audit_logs (username, aksi) VALUES ('".$_SESSION['username']."', 'Menambahkan inventaris FIFO baru: $nama')");
}

// Ambil data manifest nyata dari database
$stocks = [];
$result = $conn->query("SELECT * FROM fifo_stock ORDER BY tanggal_masuk ASC, id ASC");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $stocks[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gudang FIFO — NutriCount ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 font-sans p-4 md:p-8">
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex justify-between items-center bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
            <a href="dashboard.php" class="text-xs font-bold text-slate-500 hover:text-slate-900 transition">&larr; Kembali ke Dashboard</a>
            <span class="text-xs text-slate-400 font-bold"><span class="w-2 h-2 inline-block bg-emerald-500 rounded-full animate-pulse mr-1"></span> Live DB Terhubung</span>
        </div>

        <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
            <h3 class="text-sm font-bold text-slate-900 mb-4">Registrasi Manifes Masuk Gudang Baru</h3>
            <form method="POST" action="" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <input type="text" name="nama_bahan" required placeholder="Nama Bahan Pokok (ex: Tepung Terigu)" class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                <input type="date" name="tanggal_masuk" required class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none">
                <button type="submit" name="add_stock" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl text-xs uppercase tracking-wider transition">Injeksi ke Gudang</button>
            </form>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 bg-slate-50/50">
                <h4 class="text-sm font-bold text-slate-900">Alur Rotasi Bahan Baku Aktif</h4>
            </div>
            <div class="divide-y divide-slate-100 p-2">
                <?php if(empty($stocks)): ?>
                    <p class="text-center p-8 text-slate-400 text-xs font-medium">Gudang kosong. Gunakan panel di atas untuk mengisi database inventaris.</p>
                <?php else: ?>
                    <?php foreach ($stocks as $index => $item): 
                        $is_priority = ($index === 0); // Barang terlama otomatis wajib keluar pertama
                    ?>
                    <div class="p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 <?= $is_priority ? 'bg-rose-50 text-rose-600 border border-rose-200' : 'bg-slate-100 text-slate-500' ?> rounded-xl flex items-center justify-center font-mono text-xs font-bold">#<?= $item['id'] ?></div>
                            <div>
                                <h5 class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($item['nama_bahan']) ?></h5>
                                <span class="text-xs text-slate-400">Masuk: <strong><?= date('d M Y', strtotime($item['tanggal_masuk'])) ?></strong></span>
                            </div>
                        </div>
                        <div>
                            <?php if ($is_priority): ?>
                                <span class="px-3 py-1.5 rounded-xl text-xs font-black bg-rose-500 text-white shadow-sm">WAJIB KELUAR PERTAMA</span>
                            <?php else: ?>
                                <span class="px-3 py-1.5 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">Antrean Aman</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>