<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
$isAdmin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NutriCount ERP — Premium Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .premium-bg { background-color: #006aff; background-image: radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.05) 0px, transparent 50%), radial-gradient(at 100% 0%, rgba(236, 72, 153, 0.04) 0px, transparent 50%); background-attachment: fixed; }
        .grid-overlay { background-image: linear-gradient(rgba(0, 0, 0, 0.01) 1px, transparent 1px), linear-gradient(90deg, rgba(0, 0, 0, 0.01) 1px, transparent 1px); background-size: 20px 20px; }
        .glass-card { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); }
        .premium-card { transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); }
        .premium-card:hover { transform: translateY(-4px); background: #ffffff; box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.05); }
    </style>
</head>
<body class="premium-bg text-slate-700 min-h-screen antialiased relative">
    <div class="absolute inset-0 grid-overlay pointer-events-none z-0"></div>
    <div class="h-1.5 w-full bg-gradient-to-r from-blue-500 via-indigo-500 to-emerald-500 relative z-10"></div>
    
    <header class="glass-card border-b border-slate-200 px-4 md:px-10 py-4 flex flex-col md:flex-row justify-between items-center sticky top-0 z-50 shadow-sm">
        <div class="flex items-center gap-3">
            <div class="bg-blue-600 p-2.5 rounded-xl shadow-md"><i class="fa-solid fa-chart-line text-white"></i></div>
            <div>
                <h1 class="text-xl font-black text-slate-900 leading-none">Nutri<span class="text-blue-600">Count</span></h1>
                <span class="text-[9px] font-bold text-slate-400 tracking-widest uppercase block mt-1">Enterprise ERP</span>
            </div>
        </div>
        <div class="flex items-center gap-4 mt-4 md:mt-0">
            <div class="flex items-center gap-2 text-xs font-bold">
                <span class="bg-indigo-50 text-indigo-600 px-3 py-1.5 rounded-xl uppercase border border-indigo-100">Role: <?= strtoupper($_SESSION['role']) ?></span>
                <span class="bg-white text-slate-600 px-3 py-1.5 rounded-xl border border-slate-200 shadow-sm"><i class="fa-regular fa-user mr-1.5"></i><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
            <a href="index.php" class="bg-slate-900 hover:bg-rose-600 text-white font-bold py-2 px-5 rounded-xl text-xs transition-all tracking-wider uppercase">Keluar</a>
        </div>
    </header>

    <main class="p-4 md:p-10 max-w-7xl mx-auto space-y-8 relative z-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="glass-card border border-slate-200 p-5 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">HPP Rata-Rata</span>
                    <h4 id="realtime_hpp" class="text-2xl font-black text-slate-900">Rp --</h4>
                </div>
                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center border border-blue-100"><i class="fa-solid fa-calculator"></i></div>
            </div>
            <div class="glass-card border border-slate-200 p-5 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Nota Hari Ini</span>
                    <h4 id="realtime_ocr" class="text-2xl font-black text-slate-900">-- Berkas</h4>
                </div>
                <div class="w-10 h-10 bg-pink-50 text-pink-600 rounded-xl flex items-center justify-center border border-pink-100"><i class="fa-solid fa-receipt"></i></div>
            </div>
            <div class="glass-card border border-slate-200 p-5 rounded-2xl flex items-center justify-between shadow-sm">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Gudang FIFO Aktif</span>
                    <h4 id="realtime_fifo" class="text-2xl font-black text-slate-900">-- Item</h4>
                </div>
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center border border-emerald-100"><i class="fa-solid fa-boxes-stacked"></i></div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest">Klaster Navigasi Fungsional</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <a href="fitur1_hpp.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4 border border-blue-100"><i class="fa-solid fa-calculator text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">1. HPP Dinamis</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Kalkulasi real-time modal bahan pangan menjadi perkiraan nilai jual per porsi.</p>
                    </div>
                    <span class="text-[10px] font-black text-blue-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

                <a href="fitur2_ocr.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-pink-50 text-pink-600 rounded-xl flex items-center justify-center mb-4 border border-pink-100"><i class="fa-solid fa-camera text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">2. Scan Kuitansi AI</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Simulasi pemindaian nota dan kuitansi logistik langsung otomatis masuk struktur DB.</p>
                    </div>
                    <span class="text-[10px] font-black text-pink-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

                <a href="fitur3_fifo.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-xl flex items-center justify-center mb-4 border border-emerald-100"><i class="fa-solid fa-boxes-stacked text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">3. Logistik FIFO</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Pantau rotasi stok bahan baku terlama berdasarkan manifest database gudang.</p>
                    </div>
                    <span class="text-[10px] font-black text-emerald-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

                <a href="fitur4_tax.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center mb-4 border border-orange-100"><i class="fa-solid fa-file-invoice-dollar text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">4. Rekapitulasi Pajak</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Pemotongan pajak retribusi supplier otomatis dari data riwayat invoice belanja.</p>
                    </div>
                    <span class="text-[10px] font-black text-orange-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

                <a href="fitur5_audit.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-4 border border-indigo-100"><i class="fa-solid fa-fingerprint text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">5. Jejak Audit Forensik</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Rekam jejak otomatis seluruh aksi operator langsung dari tabel log audit internal.</p>
                    </div>
                    <span class="text-[10px] font-black text-indigo-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

                <a href="fitur6_secure.php" class="premium-card glass-card p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center mb-4 border border-teal-100"><i class="fa-solid fa-key text-lg"></i></div>
                        <h4 class="font-extrabold text-slate-900 mb-1.5 text-base">6. Konsol Enkripsi</h4>
                        <p class="text-slate-400 text-xs leading-relaxed">Informasi otentikasi enkripsi token sesi pengguna aktif saat ini di enkstraksi.</p>
                    </div>
                    <span class="text-[10px] font-black text-teal-600 mt-6 uppercase tracking-wider">Buka Modul &rarr;</span>
                </a>

            </div>
        </div>
    </main>

    <footer class="text-center py-12 text-slate-400 text-[10px] font-bold uppercase tracking-widest relative z-10">
        NutriCount Platform &copy; 2026 • Prabogo Secure Enterprise Logistics
    </footer>

    <script>
        function perbaruiDataDasbor() {
            fetch('api_stats.php')
                .then(response => response.json())
                .then(data => {
                    if (data.error) return;
                    document.getElementById('realtime_hpp').innerHTML = 'Rp ' + Number(data.avg_hpp).toLocaleString('id-ID');
                    document.getElementById('realtime_ocr').innerHTML = data.total_nota + ' Berkas';
                    document.getElementById('realtime_fifo').innerHTML = data.total_fifo + ' Item';
                })
                .catch(error => console.log('Sinkronisasi latar belakang aktif...'));
        }
        perbaruiDataDasbor();
        setInterval(perbaruiDataDasbor, 4000);
    </script>
</body>
</html>