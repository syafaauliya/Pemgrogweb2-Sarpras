<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

$namaUser = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Pengguna';
$role = $_SESSION['role'] ?? '';

$roleLabel = match ($role) {
    'guru' => 'Guru',
    'siswa' => 'Siswa',
    default => 'Pengguna'
};
?>

<!DOCTYPE html>
<html lang="id" class="<?= $isLight ? 'light' : 'dark' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - AssetFlow</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
</head>



<body class="min-h-screen font-['Inter'] <?= $isLight ? 'bg-gradient-to-br from-slate-50 via-white to-blue-50 text-slate-800' : 'bg-[#0a0f1d] text-slate-100' ?>">

<!-- SIDEBAR GURU / SISWA: desain mengikuti sidebar admin -->
<aside class="fixed left-0 top-0 h-screen w-64 z-50 flex flex-col backdrop-blur-2xl border-r <?= $isLight ? 'bg-white/85 border-slate-200/80 shadow-[4px_0_24px_rgba(15,23,42,0.04)]' : 'bg-[#161b2a]/85 border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]' ?>">
    <div class="p-6 flex flex-col gap-2">
        <a href="?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/30">
                <span class="material-symbols-outlined text-[22px]">corporate_fare</span>
            </div>
            <div class="flex flex-col">
                <span class="font-bold text-lg tracking-tight leading-none <?= $isLight ? 'text-slate-900' : 'text-white' ?>">AssetFlow</span>
                <span class="font-mono text-[10px] text-blue-500 font-bold uppercase tracking-widest mt-1">SIM Sarpras</span>
            </div>
        </a>
        <div class="mt-2 px-3 py-1.5 rounded-lg <?= $isLight ? 'bg-slate-100/90 border border-slate-200/60' : 'bg-white/5 border border-white/10' ?>">
            <p class="text-xs font-semibold <?= $isLight ? 'text-slate-700' : 'text-slate-200' ?> truncate">SMK Setia Gama</p>
            <p class="text-[10px] text-slate-400 truncate">Academic Asset Portal</p>
        </div>
    </div>

    <nav class="flex-1 px-4 py-2 flex flex-col gap-1.5 overflow-y-auto">
        <a href="?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold">
            <span class="material-symbols-outlined text-[20px]">dashboard</span><span>Dashboard</span>
        </a>
        <a href="?page=buat-laporan&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all <?= $isLight ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
            <span class="material-symbols-outlined text-[20px]">add_circle</span><span>Buat Laporan</span>
        </a>
        <a href="?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>#laporan-saya" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all <?= $isLight ? 'text-slate-600 hover:bg-slate-100' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
            <span class="material-symbols-outlined text-[20px]">summarize</span><span>Laporan Saya</span>
        </a>
    </nav>

    <div class="p-4 flex flex-col gap-3">
        <div class="p-3 rounded-xl <?= $isLight ? 'bg-slate-100/90 border border-slate-200/70' : 'bg-white/5 border border-white/10' ?>">
            <p class="text-[11px] text-slate-400 font-medium">Login sebagai</p>
            <p class="text-sm font-semibold mt-1 <?= $isLight ? 'text-slate-700' : 'text-slate-200' ?>"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <a href="logout.php" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-rose-500 hover:bg-rose-500/10 transition-all">
            <span class="material-symbols-outlined text-[20px]">logout</span><span>Keluar Sistem</span>
        </a>
    </div>
</aside>

<!-- AREA KONTEN DI SISI KANAN SIDEBAR -->
<div class="pl-64 min-h-screen">
    
    <!-- TOPBAR -->
    <header class="fixed top-0 left-64 right-0 h-16 z-40 flex items-center justify-between px-8 backdrop-blur-xl <?= $isLight ? 'bg-white/80 border-b border-slate-200/80 shadow-sm' : 'bg-[#0e1321]/80 border-b border-white/10 shadow-[0_4px_24px_rgba(0,0,0,0.3)]' ?>">
        <div class="flex flex-col">
            <span class="text-sm font-semibold <?= $isLight ? 'text-slate-800' : 'text-white' ?>">Portal Pengguna</span>
            <span class="text-[11px] text-slate-400">Sistem Informasi Sarana dan Prasarana</span>
        </div>
        <div class="flex items-center gap-3">
            <a href="?page=pengguna-dashboard&theme=<?= $isLight ? 'dark' : 'light' ?>" title="Beralih ke mode <?= $isLight ? 'Dark' : 'Light' ?>" class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-semibold border transition-all shadow-sm <?= $isLight ? 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200' : 'bg-white/10 hover:bg-white/15 text-white border-white/10' ?>">
                <span class="material-symbols-outlined text-[16px]"><?= $isLight ? 'dark_mode' : 'light_mode' ?></span>
                <span>Mode: <?= $isLight ? 'Light' : 'Dark' ?></span>
            </a>
            <div class="flex items-center gap-2.5 pl-3 border-l <?= $isLight ? 'border-slate-200' : 'border-white/10' ?>">
                <div class="w-9 h-9 rounded-full bg-gradient-to-tr from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold text-xs shadow-md">
                    <?= htmlspecialchars(strtoupper(substr($namaUser, 0, 2)), ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div class="hidden sm:flex flex-col text-left">
                    <span class="text-xs font-bold leading-tight <?= $isLight ? 'text-slate-800' : 'text-white' ?>"><?= htmlspecialchars($namaUser, ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="text-[10px] leading-tight text-slate-400"><?= htmlspecialchars($roleLabel, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a href="logout.php" title="Keluar dari sistem" class="ml-1 w-9 h-9 rounded-lg flex items-center justify-center transition <?= $isLight ? 'text-slate-500 hover:bg-red-50 hover:text-red-500' : 'text-slate-400 hover:bg-red-500/10 hover:text-red-400' ?>">
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                </a>
            </div>
        </div>
    </header>

    <a
    href="?page=notifikasi-pengguna&theme=<?= urlencode($theme) ?>"
    class="flex items-center gap-3 px-4 py-3 rounded-xl
           hover:bg-blue-500/10 transition"
>
    <span class="material-symbols-outlined">notifications</span>
    <span>Notifikasi</span>
</a>

    <!-- CONTENT -->
    <main class="pt-24 px-8 pb-10">
        <div class="max-w-6xl mx-auto">

            <!-- HEADER -->
            <div class="mb-8">
                <p class="text-sm text-blue-500 font-semibold mb-1">Portal Pengguna</p>
                <h1 class="text-3xl font-bold <?= $isLight ? 'text-slate-900' : 'text-white' ?>">
                    Halo, <?= htmlspecialchars($namaUser) ?> 👋
                </h1>
                <p class="text-slate-400 mt-2">
                    Laporkan kerusakan fasilitas sekolah dan pantau status laporan Anda.
                </p>
            </div>

            <!-- TOMBOL LAPORAN -->
            <div class="mb-8 rounded-2xl p-6 bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                    <div>
                        <h2 class="text-xl font-bold">Menemukan fasilitas rusak?</h2>
                        <p class="text-blue-100 text-sm mt-1">
                            Laporkan kerusakan agar dapat segera ditindaklanjuti.
                        </p>
                    </div>
                    <a href="?page=buat-laporan&theme=<?= urlencode($theme) ?>" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-white text-blue-700 font-semibold hover:bg-blue-50 transition shadow-lg">
                        <span class="material-symbols-outlined">add_circle</span>
                        Buat Laporan
                    </a>
                </div>
            </div>

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                <!-- TOTAL -->
                <div class="p-5 rounded-2xl border <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">
                    <p class="text-sm text-slate-400">Total Laporan</p>
                    <p class="text-3xl font-bold mt-2"><?= number_format($stats['total']) ?></p>
                </div>
                <!-- MENUNGGU -->
                <div class="p-5 rounded-2xl border <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">
                    <p class="text-sm text-slate-400">Menunggu</p>
                    <p class="text-3xl font-bold text-amber-500 mt-2"><?= number_format($stats['menunggu']) ?></p>
                </div>
                <!-- DIPROSES -->
                <div class="p-5 rounded-2xl border <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">
                    <p class="text-sm text-slate-400">Diproses</p>
                    <p class="text-3xl font-bold text-blue-500 mt-2"><?= number_format($stats['diproses']) ?></p>
                </div>
                <!-- SELESAI -->
                <div class="p-5 rounded-2xl border <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">
                    <p class="text-sm text-slate-400">Selesai</p>
                    <p class="text-3xl font-bold text-emerald-500 mt-2"><?= number_format($stats['selesai']) ?></p>
                </div>
            </div>

            <!-- LAPORAN SAYA -->
            <div class="rounded-2xl border overflow-hidden <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">
                <div class="px-6 py-5 border-b <?= $isLight ? 'border-slate-200' : 'border-white/10' ?>">
                    <h2 class="text-lg font-bold" id="laporan-saya">Laporan Saya</h2>
                    <p class="text-sm text-slate-400 mt-1">Lima laporan terbaru yang Anda kirim.</p>
                </div>
                

                <?php if (empty($laporanSaya)): ?>
                    <div class="p-10 text-center">
                        <span class="material-symbols-outlined text-5xl text-slate-300">assignment</span>
                        <p class="font-semibold mt-3">Belum ada laporan</p>
                        <p class="text-sm text-slate-400 mt-1">Jika menemukan fasilitas rusak, silakan buat laporan.</p>
                    </div>
                <?php else: ?>
                    <div class="divide-y <?= $isLight ? 'divide-slate-100' : 'divide-white/5' ?>">
                        <?php foreach ($laporanSaya as $laporan): ?>
                            <?php
                            $status = $laporan['status'];
                            $statusClass = match ($status) {
                                'menunggu'     => 'bg-amber-50 text-amber-700',
                                'diverifikasi' => 'bg-purple-50 text-purple-700',
                                'diproses'     => 'bg-blue-50 text-blue-700',
                                'selesai'      => 'bg-emerald-50 text-emerald-700',
                                'ditolak'      => 'bg-red-50 text-red-700',
                                default        => 'bg-slate-100 text-slate-600'
                            };
                            ?>
                            <div class="px-6 py-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                                <div>
                                    <h3 class="font-semibold"><?= htmlspecialchars($laporan['judul']) ?></h3>
                                    <p class="text-sm text-slate-400 mt-1">
                                        <?= htmlspecialchars($laporan['nama_ruang']) ?>
                                        <?php if (!empty($laporan['nama_aset'])): ?>
                                            · <?= htmlspecialchars($laporan['nama_aset']) ?>
                                        <?php endif; ?>
                                    </p>
                                    <p class="text-xs text-slate-400 mt-2">
                                        <?= date('d M Y H:i', strtotime($laporan['tanggal_laporan'])) ?>
                                    </p>
                                </div>

                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="inline-flex w-fit px-3 py-1.5 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                        <?= ucfirst($status) ?>
                                    </span>
                                    <a href="?page=detail-laporan-pengguna&id=<?= (int) ($laporan['id'] ?? 0) ?>&theme=<?= urlencode($theme) ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-semibold transition <?= $isLight ? 'border-slate-200 text-blue-700 hover:bg-blue-50' : 'border-white/10 text-blue-300 hover:bg-white/5' ?>">
                                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                                        Detail
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

</body>
</html>