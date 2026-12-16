<?php
$currentPage = 'lokasi';
$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');
?>

<!DOCTYPE html>
<html class="<?= $isLight ? 'light' : 'dark' ?>" lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AssetFlow - Tambah Ruangan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet">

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


<body class="<?= $isLight
    ? 'bg-gradient-to-br from-slate-50 via-slate-100 to-blue-50 text-slate-800'
    : 'bg-[#0a0f1d] text-[#dee2f6]' ?> font-sans min-h-screen">

    <!-- Ambient Glow -->
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

        <div class="absolute top-[-10%] left-[-10%]
                    w-[50rem] h-[50rem]
                    rounded-full
                    <?= $isLight ? 'bg-blue-400/10' : 'bg-primary/10' ?>
                    blur-[140px]">
        </div>

        <div class="absolute top-[30%] right-[-15%]
                    w-[45rem] h-[45rem]
                    rounded-full
                    <?= $isLight ? 'bg-indigo-300/15' : 'bg-secondary/10' ?>
                    blur-[150px]">
        </div>

    </div>


    <!-- Sidebar -->
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>


    <div class="pl-64 flex flex-col min-h-screen relative z-10">

        <!-- Topbar -->
        <?php require __DIR__ . '/../layouts/topbar.php'; ?>


        <main class="w-full pt-20 px-8 pb-12 flex-1">

            <div class="max-w-6xl mx-auto">


                <!-- HEADER -->

                <div class="flex items-center gap-4 mb-6">

                    <a href="?page=lokasi&theme=<?= $theme ?>"
                       class="w-11 h-11 rounded-xl
                       <?= $isLight
                           ? 'bg-white border border-slate-200 text-slate-600'
                           : 'bg-white/5 border border-white/10 text-white' ?>
                       flex items-center justify-center
                       hover:bg-blue-500 hover:text-white
                       transition">

                        <span class="material-symbols-outlined">
                            arrow_back
                        </span>

                    </a>


                    <div>

                        <p class="text-xs text-blue-500 font-semibold mb-1">
                            Master Ruangan & Lokasi
                        </p>

                        <h1 class="font-display text-2xl md:text-3xl font-bold
                        <?= $isLight ? 'text-slate-900' : 'text-white' ?>">

                            Tambah Ruangan Baru

                        </h1>

                    </div>

                </div>


                <!-- FORM -->

                <div class="<?= $isLight
                    ? 'bg-white/90 border border-slate-200 shadow-sm'
                    : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]' ?>

                    rounded-2xl backdrop-blur-2xl overflow-hidden">


                    <form method="POST"
                          action="?page=lokasi-tambah&theme=<?= $theme ?>">


                        <!-- INFORMASI RUANGAN -->

                        <div class="p-6 md:p-8">

                            <div class="mb-6">

                                <h2 class="font-display text-lg font-bold
                                <?= $isLight ? 'text-slate-900' : 'text-white' ?>">

                                    Informasi Ruangan

                                </h2>

                                <p class="text-sm
                                <?= $isLight ? 'text-slate-500' : 'text-slate-400' ?>">

                                    Masukkan informasi dasar ruangan.

                                </p>

                            </div>


                            <!-- GRID -->

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


                                <!-- KODE -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Kode Ruangan

                                    </label>

                                    <input
                                        type="text"
                                        name="kode"
                                        required
                                        placeholder="Contoh: LAB-KOM-1"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- NAMA RUANGAN -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Nama Ruangan

                                    </label>

                                    <input
                                        type="text"
                                        name="nama_ruang"
                                        required
                                        placeholder="Contoh: Lab Komputer 1"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- GEDUNG -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Gedung

                                    </label>

                                    <input
                                        type="text"
                                        name="gedung"
                                        required
                                        placeholder="Contoh: Gedung B"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- LANTAI -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Lantai

                                    </label>

                                    <input
                                        type="text"
                                        name="lantai"
                                        required
                                        placeholder="Contoh: Lt. 2"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- PIC -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Nama PIC

                                    </label>

                                    <input
                                        type="text"
                                        name="pic_nama"
                                        required
                                        placeholder="Contoh: Budi Santoso, S.Kom"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- KONTAK PIC -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Kontak PIC

                                    </label>

                                    <input
                                        type="text"
                                        name="pic_kontak"
                                        required
                                        placeholder="Contoh: 081234567890"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                </div>


                                <!-- KAPASITAS -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Kapasitas Ruangan

                                    </label>

                                    <input
                                        type="number"
                                        name="kapasitas"
                                        min="0"
                                        required
                                        placeholder="Contoh: 36"
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                    <p class="mt-1 text-[11px] text-slate-400">
                                        Masukkan jumlah orang yang dapat ditampung ruangan.
                                    </p>

                                </div>


                                <!-- KONDISI RUANGAN -->

                                <div>

                                    <label class="block text-xs font-semibold mb-2
                                    <?= $isLight ? 'text-slate-700' : 'text-slate-300' ?>">

                                        Kondisi Ruangan

                                    </label>

                                    <select
                                        name="kondisi_ruang"
                                        required
                                        class="w-full px-4 py-3 rounded-xl
                                        <?= $isLight
                                            ? 'bg-slate-50 border border-slate-200 text-slate-800'
                                            : 'bg-white/5 border border-white/10 text-white' ?>
                                        outline-none focus:ring-2 focus:ring-blue-500">

                                        <option value="Baik">
                                            Baik
                                        </option>

                                        <option value="Sangat Baik">
                                            Sangat Baik
                                        </option>

                                        <option value="Perlu Servis">
                                            Perlu Servis
                                        </option>

                                        <option value="Rusak">
                                            Rusak
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <!-- FOOTER BUTTON -->

                        <div class="px-6 md:px-8 py-5
                        border-t
                        <?= $isLight
                            ? 'border-slate-200 bg-slate-50/70'
                            : 'border-white/10 bg-white/[0.02]' ?>

                        flex justify-end gap-3">


                            <!-- BATAL -->

                            <a href="?page=lokasi&theme=<?= $theme ?>"
                               class="px-5 py-2.5 rounded-xl
                               <?= $isLight
                                   ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                   : 'bg-white/5 text-slate-300 hover:bg-white/10' ?>

                               text-xs font-semibold transition">

                                Batal

                            </a>


                            <!-- SIMPAN -->

                            <button
                                type="submit"
                                name="simpan"
                                class="inline-flex items-center gap-2
                                px-5 py-2.5 rounded-xl
                                bg-gradient-to-r from-blue-600 to-indigo-600
                                hover:from-blue-700 hover:to-indigo-700
                                text-white text-xs font-semibold
                                shadow-lg shadow-blue-500/30
                                transition-all hover:scale-[1.01]">

                                <span class="material-symbols-outlined text-[18px]">
                                    save
                                </span>

                                Simpan Ruangan

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </main>

    </div>

</body>
</html>