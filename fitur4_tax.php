<?php
session_start();
include 'config.php';
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
$invoices = $conn->query("SELECT * FROM vendor_invoices ORDER BY tanggal_scan DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pajak — NutriCount</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-xl bg-white border border-slate-200 p-6 rounded-3xl shadow-xl">
        <h2 class="text-lg font-extrabold text-slate-900 mb-2">Pajak Retribusi Supplier (0.5%)</h2>
        <p class="text-slate-400 text-xs mb-4">Data potongan retribusi ditarik otomatis dari riwayat transaksi modul OCR:</p>
        
        <div class="space-y-3 max-h-72 overflow-y-auto mb-6 pr-1">
            <?php if($invoices && $invoices->num_rows > 0): ?>
                <?php while($row = $invoices->fetch_assoc()): ?>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200/80 flex justify-between items-center">
                    <div>
                        <div class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($row['nama_vendor']) ?></div>
                        <div class="text-slate-400 text-[11px]"><?= $row['tanggal_scan'] ?></div>
                    </div>
                    <div class="text-right">
                        <div class="text-rose-600 font-extrabold text-sm">-Rp <?= number_format($row['potongan_pajak'], 0, ',', '.') ?></div>
                        <span class="text-[10px] bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded-md font-bold uppercase">Terpotong</span>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-xs text-slate-400 py-6">Belum ada invoice suplier terdeteksi. Silakan lakukan simulasi scan berkas terlebih dahulu.</p>
            <?php endif; ?>
        </div>
        <a href="dashboard.php" class="block text-center text-slate-400 font-bold text-xs hover:text-orange-600 transition">&larr; KEMBALI KE PANEL UTAMA</a>
    </div>
</body>
</html> 