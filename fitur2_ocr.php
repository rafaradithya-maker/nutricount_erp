<?php
session_start();
include 'config.php';
if (!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

if(isset($_POST['simulate_scan'])) {
    $nama_berkas = "NOTA_RETAIL_" . rand(100,999) . ".PNG";
    $vendor = $_POST['vendor_name'];
    $pajak = rand(15000, 45000);
    
    // Simpan ke log manifest OCR
    $conn->query("INSERT INTO ocr_logs (nama_berkas) VALUES ('$nama_berkas')");
    // Simpan ke invoice perpajakan suplier
    $conn->query("INSERT INTO vendor_invoices (nama_vendor, tanggal_scan, potongan_pajak) VALUES ('$vendor', NOW(), $pajak)");
    // Simpan ke log audit
    $conn->query("INSERT INTO audit_logs (username, aksi) VALUES ('".$_SESSION['username']."', 'Ekstraksi dokumen OCR Vendor: $vendor')");
    
    $success = "Berkas $nama_berkas sukses diunggah dan dianalisis!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Scan — NutriCount</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 p-8 rounded-3xl shadow-xl text-center space-y-6">
        <h2 class="text-xl font-extrabold text-slate-900">AI Kuitansi Optical Scanner</h2>
        <?php if(isset($success)): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 p-3.5 rounded-xl text-xs font-bold"><?= $success ?></div>
        <?php endif; ?>
        <form method="POST" action="" class="space-y-4 text-left">
            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nama Perusahaan / Supplier</label>
                <input type="text" name="vendor_name" required placeholder="Contoh: PT Sumber Beras Nusantara" class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none text-sm focus:border-pink-500 transition">
            </div>
            <button type="submit" name="simulate_scan" class="w-full bg-pink-600 hover:bg-pink-500 text-white font-bold py-3.5 rounded-xl text-xs uppercase tracking-wider transition shadow-lg shadow-pink-500/10">Simulasikan Proses Pemindaian Nota</button>
        </form>
        <a href="dashboard.php" class="block text-slate-400 font-bold text-xs hover:text-pink-600 transition">&larr; KEMBALI KE DASHBOARD</a>
    </div>
</body>
</html>