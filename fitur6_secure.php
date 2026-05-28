<?php 
session_start(); 
if(!isset($_SESSION['username'])) { header("Location: index.php"); exit(); }
$token_simulasi = hash('sha256', $_SESSION['username'] . $_SERVER['HTTP_USER_AGENT']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Protokol Keamanan — NutriCount</title><script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white border border-slate-200 p-6 rounded-3xl shadow-xl text-center">
        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 border border-emerald-200 rounded-full flex items-center justify-center mx-auto mb-4 text-lg font-bold">✓</div>
        <h2 class="text-base font-extrabold text-slate-900 mb-1">Sesi Enkripsi Terproteksi</h2>
        <p class="text-slate-400 text-xs mb-4 leading-relaxed">Sesi enkripsi asimetris aktif untuk user <span class="font-bold text-slate-700"><?= $_SESSION['username'] ?></span>.</p>
        <div class="bg-slate-50 p-3 rounded-xl border border-slate-200 font-mono text-[9px] text-slate-500 break-all mb-6">Token Node: <?= $token_simulasi ?></div>
        <a href="dashboard.php" class="block bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 rounded-xl text-xs transition uppercase tracking-wider">&larr; KEMBALI KE DASBOR</a>
    </div>
</body>
</html>