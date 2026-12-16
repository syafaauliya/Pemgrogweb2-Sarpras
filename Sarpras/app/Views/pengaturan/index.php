<?php
$currentPage = 'pengaturan';
$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');
?>
<!DOCTYPE html>
<html class="<?= $isLight ? 'light' : 'dark' ?>" lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AssetFlow - Pengaturan Sistem SIM Sarpras</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "<?= $isLight ? '#2563eb' : '#adc6ff' ?>",
                        "primary-container": "<?= $isLight ? '#3b82f6' : '#4d8eff' ?>",
                        "surface": "<?= $isLight ? '#ffffff' : '#0e1321' ?>",
                        "surface-container": "<?= $isLight ? '#f1f5f9' : '#1a1f2e' ?>",
                        "surface-container-high": "<?= $isLight ? '#e2e8f0' : '#252a39' ?>",
                        "surface-container-low": "<?= $isLight ? '#f8fafc' : '#161b2a' ?>",
                        "surface-container-lowest": "<?= $isLight ? '#ffffff' : '#090e1c' ?>",
                        "tertiary": "<?= $isLight ? '#059669' : '#4edea3' ?>",
                        "secondary": "<?= $isLight ? '#7c3aed' : '#d0bcff' ?>",
                        "error": "<?= $isLight ? '#e11d48' : '#ffb4ab' ?>",
                        "outline": "<?= $isLight ? '#64748b' : '#8c909f' ?>"
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace']
                    }
                }
            }
        };
    </script>
</head>
<body class="<?= $isLight ? 'bg-gradient-to-br from-slate-50 via-slate-100 to-blue-50 text-slate-800' : 'bg-[#0a0f1d] text-[#dee2f6]' ?> font-sans min-h-screen relative overflow-x-hidden">

    <!-- Ambient Glow Lights -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[50rem] h-[50rem] rounded-full <?= $isLight ? 'bg-blue-400/10' : 'bg-primary/10' ?> blur-[140px]"></div>
        <div class="absolute top-[30%] right-[-15%] w-[45rem] h-[45rem] rounded-full <?= $isLight ? 'bg-indigo-300/15' : 'bg-secondary/10' ?> blur-[150px]"></div>
    </div>

    <!-- Include Reusable Sidebar -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="pl-64 flex flex-col min-h-screen relative z-10">
        <!-- Include Reusable Topbar -->
        <?php require __DIR__ . '/../layouts/topbar.php'; ?>

        <main class="w-full pt-20 px-8 pb-12 flex-1">
            <div class="max-w-4xl mx-auto flex flex-col gap-6">

                <!-- Header Bar -->
                <div class="flex items-center justify-between p-6 rounded-2xl <?= $isLight ? 'bg-white/80 border border-slate-200/80 shadow-sm' : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]' ?> backdrop-blur-2xl">
                    <div>
                        <nav class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                            <a href="?page=dashboard&theme=<?= $theme ?>" class="hover:text-blue-500">Dashboard</a>
                            <span class="material-symbols-outlined text-[14px]">chevron_right</span>
                            <span class="text-blue-500 font-semibold">Pengaturan Sistem</span>
                        </nav>
                        <h1 class="font-display text-2xl font-bold <?= $isLight ? 'text-slate-900' : 'text-white' ?> tracking-tight">Konfigurasi Sistem Sarpras</h1>
                        <p class="text-xs text-slate-400">Atur profil institusi, parameter tahun akademik, dan sinkronisasi database MySQL</p>
                    </div>
                </div>

                <!-- Settings Card -->
                <div class="p-8 rounded-2xl <?= $isLight ? 'bg-white/80 border border-slate-200/80 shadow-sm' : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]' ?> backdrop-blur-2xl space-y-6">
                    <form onsubmit="event.preventDefault(); alert('Pengaturan sistem berhasil disimpan!');">
                        <div class="space-y-6 text-xs">
                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-blue-500 mb-4 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">school</span> Profil Institusi Sekolah
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-semibold mb-1 text-slate-400">Nama Sekolah</label>
                                        <input type="text" value="SMK Setia Gama" class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-800' : 'bg-white/5 border border-white/10 text-white' ?> focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1 text-slate-400">NPSN Sekolah</label>
                                        <input type="text" value="20108922" class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-800' : 'bg-white/5 border border-white/10 text-white' ?> focus:outline-none">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block font-semibold mb-1 text-slate-400">Semester & Tahun Akademik Aktif</label>
                                        <select class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-800' : 'bg-slate-900 border border-white/10 text-white' ?> focus:outline-none">
                                            <option selected>Semester Genap 2024/2025</option>
                                            <option>Semester Ganjil 2024/2025</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class="<?= $isLight ? 'border-slate-100' : 'border-white/5' ?>">

                            <div>
                                <h3 class="text-sm font-bold uppercase tracking-wider text-blue-500 mb-4 flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">database</span> Konfigurasi Database (XAMPP MySQL)
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block font-semibold mb-1 text-slate-400">Host Database</label>
                                        <input type="text" value="127.0.0.1" readonly class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-500' : 'bg-white/5 border border-white/10 text-slate-400' ?>">
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1 text-slate-400">Nama Database</label>
                                        <input type="text" value="db_sarpras" readonly class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-500' : 'bg-white/5 border border-white/10 text-slate-400' ?>">
                                    </div>
                                    <div>
                                        <label class="block font-semibold mb-1 text-slate-400">Port</label>
                                        <input type="text" value="3306" readonly class="w-full px-3.5 py-2.5 rounded-xl <?= $isLight ? 'bg-slate-100 border border-slate-200 text-slate-500' : 'bg-white/5 border border-white/10 text-slate-400' ?>">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-end pt-4 border-t <?= $isLight ? 'border-slate-100' : 'border-white/5' ?>">
                                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold shadow-md shadow-blue-500/30">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>
</body>
</html>
