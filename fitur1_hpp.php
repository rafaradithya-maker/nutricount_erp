<?php
session_start();
include 'config.php';
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $biaya = intval($_POST['biaya']);
    $porsi = intval($_POST['porsi']);
    $hasil = ($porsi > 0) ? ($biaya / $porsi) : 0;
    
    // Log kegiatan kalkulasi ke Audit Trail
    $conn->query("INSERT INTO audit_logs (username, aksi) VALUES ('".$_SESSION['username']."', 'Menghitung simulasi HPP: Rp ".number_format($hasil)." per porsi')");
    $success_msg = "Perhitungan disimpan ke log audit.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator HPP — NutriCount</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;700;800&display=swap" rel="stylesheet">
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white border border-slate-200 p-8 rounded-3xl shadow-xl">
        <h2 class="text-xl font-extrabold text-slate-900 text-center mb-6">Kalkulator HPP Dinamis</h2>
        <form method="POST" action="">
            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Belanja (IDR)</label>
                    <input type="number" name="biaya" id="biaya" value="1500000" oninput="hitungKonstan()" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 transition">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Target Kapasitas Porsi</label>
                    <input type="number" name="porsi" id="porsi" value="100" oninput="hitungKonstan()" required class="w-full p-3.5 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-blue-500 transition">
                </div>
                <div class="bg-blue-600 p-5 rounded-2xl text-center text-white font-bold my-2 shadow-inner">
                    <span class="text-[10px] text-blue-200 block uppercase tracking-wider mb-1">Hasil Per Porsi</span>
                    <div class="text-2xl font-black">Rp <span id="hasil">15.000</span></div>
                </div>
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 rounded-xl text-xs uppercase tracking-wider transition">Simpan Laporan Log</button>
            </div>
        </form>
        <a href="dashboard.php" class="block text-center text-slate-400 font-bold text-xs hover:text-blue-600 mt-6 transition">&larr; KEMBALI KE DASHBOARD</a>
    </div>
    <script>
        function hitungKonstan() {
            const b = document.getElementById('biaya').value;
            const p = document.getElementById('porsi').value;
            const res = p > 0 ? Math.round(b / p) : 0;
            document.getElementById('hasil').innerText = res.toLocaleString('id-ID');
        }
    </script>
</body>
</html>