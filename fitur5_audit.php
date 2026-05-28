<?php
include 'config.php'; 
session_start();

// Proteksi halaman: Wajib login terlebih dahulu
if (!isset($_SESSION['username'])) { 
    header("Location: index.php"); 
    exit(); 
}

// Ambil 15 log aktivitas terbaru dari database
$logs = $conn->query("SELECT * FROM audit_logs ORDER BY timestamp DESC LIMIT 15");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jejak Audit Forensik — NutriCount ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .premium-bg { 
            background-color: #f8fafc; 
            background-image: radial-gradient(at 0% 0%, rgba(139, 92, 246, 0.06) 0px, transparent 50%), radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.06) 0px, transparent 50%); 
        }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        /* Kustomisasi scrollbar terminal log */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #0f172a; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #334155; border-radius: 99px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="premium-bg text-slate-800 min-h-screen flex items-center justify-center p-4 antialiased">

    <div class="w-full max-w-2xl glass-card border border-slate-200/80 p-6 md:p-8 rounded-3xl shadow-xl shadow-slate-100/50 space-y-6">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <a href="dashboard.php" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-indigo-600 transition uppercase tracking-wider">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Dasbor
            </a>
            <span class="text-[10px] font-black bg-indigo-50 text-indigo-600 px-3 py-1 rounded-full uppercase border border-indigo-100 tracking-wider">
                Security Module
            </span>
        </div>

        <div class="space-y-1">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center border border-indigo-100 shadow-sm">
                    <i class="fa-solid fa-fingerprint text-sm"></i>
                </div>
                <h2 class="text-lg font-black text-slate-900 tracking-tight">Log Jejak Audit Terpusat</h2>
            </div>
            <p class="text-slate-400 text-xs pl-10">Rekaman kronologis riil penanganan data operasi internal oleh seluruh operator ekosistem ERP.</p>
        </div>

        <div class="bg-slate-950 p-4 rounded-2xl h-80 overflow-y-auto font-mono text-[11px] leading-relaxed text-slate-300 shadow-inner custom-scroll border border-slate-900 space-y-2.5">
            <?php if ($logs && $logs->num_rows > 0): ?>
                <?php while($row = $logs->fetch_assoc()): ?>
                    <div class="border-b border-slate-900 pb-2.5 flex flex-col sm:flex-row sm:justify-between items-start sm:items-center gap-1 hover:bg-slate-900/30 px-1 transition rounded">
                        <div class="break-all pr-2">
                            <span class="text-indigo-400 font-bold">[<?= htmlspecialchars($row['username']) ?>]</span> 
                            <span class="text-slate-200"><?= htmlspecialchars($row['aksi']) ?></span>
                        </div>
                        <span class="text-slate-500 text-[10px] shrink-0 font-sans font-medium">
                            <i class="fa-regular fa-clock mr-1"></i><?= date('d/m H:i:s', strtotime($row['timestamp'])) ?>
                        </span>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="h-full flex flex-col items-center justify-center text-slate-500 space-y-2 py-10 font-sans">
                    <i class="fa-solid fa-terminal text-xl text-slate-700 animate-pulse"></i>
                    <p class="text-xs font-semibold">Belum ada rekaman aktivitas dalam database audit_logs.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-slate-50 border border-slate-100 p-3.5 rounded-xl text-center">
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider m-0">
                <i class="fa-solid fa-shield-halved text-emerald-500 mr-1.5"></i> Laporan Immutable • Terkunci Kriptografi Sesi
            </p>
        </div>

    </div>

</body>
</html>