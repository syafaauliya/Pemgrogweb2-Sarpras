<?php
$currentPage = 'kategori';
$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');
?>
<!DOCTYPE html>
<html class="<?= $isLight ? 'light' : 'dark' ?>" lang="id">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>AssetFlow - Master Data Kategori Sarpras</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet"
    >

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


<body
    class="<?= $isLight
        ? 'bg-gradient-to-br from-slate-50 via-slate-100 to-blue-50 text-slate-800'
        : 'bg-[#0a0f1d] text-[#dee2f6]'
    ?>
    font-sans min-h-screen relative overflow-x-hidden"
>


    <!-- Ambient Glow Lights -->

    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

        <div
            class="absolute top-[-10%] left-[-10%] w-[50rem] h-[50rem] rounded-full
            <?= $isLight ? 'bg-blue-400/10' : 'bg-primary/10' ?>
            blur-[140px]"
        ></div>

        <div
            class="absolute top-[30%] right-[-15%] w-[45rem] h-[45rem] rounded-full
            <?= $isLight ? 'bg-indigo-300/15' : 'bg-secondary/10' ?>
            blur-[150px]"
        ></div>

    </div>


    <!-- Sidebar -->

    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>


    <div class="pl-64 flex flex-col min-h-screen relative z-10">


        <!-- Topbar -->

        <?php require __DIR__ . '/../layouts/topbar.php'; ?>


        <main class="w-full pt-20 px-8 pb-12 flex-1">

            <div class="flex flex-col gap-6">


                <!-- Header Bar -->

                <div
                    class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 p-6 rounded-2xl
                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                    ?>
                    backdrop-blur-2xl"
                >

                    <div class="space-y-1.5">

                        <nav
                            class="flex items-center gap-2 text-xs text-slate-400 mb-1"
                        >

                            <a
                                href="?page=dashboard&theme=<?= $theme ?>"
                                class="hover:text-blue-500"
                            >
                                Dashboard
                            </a>

                            <span class="material-symbols-outlined text-[14px]">
                                chevron_right
                            </span>

                            <span class="text-blue-500 font-semibold">
                                Master Kategori
                            </span>

                        </nav>


                        <h1
                            class="font-display text-2xl md:text-3xl font-bold
                            <?= $isLight ? 'text-slate-900' : 'text-white' ?>
                            tracking-tight"
                        >
                            Master Kategori Sarana & Prasarana
                        </h1>


                        <p
                            class="text-sm
                            <?= $isLight ? 'text-slate-500' : 'text-slate-400' ?>
                            max-w-3xl"
                        >
                            Kelola pembagian kelompok inventaris, penanggung jawab teknis per bidang, serta ringkasan valuasi masing-masing kategori.
                        </p>

                    </div>


                    <button
                        onclick="alert('Membuka modal Tambah Kategori Baru...');"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                        bg-gradient-to-r from-blue-600 to-indigo-600
                        hover:from-blue-700 hover:to-indigo-700
                        text-white text-xs font-semibold
                        shadow-lg shadow-blue-500/30
                        transition-all hover:scale-[1.01]"
                    >

                        <span class="material-symbols-outlined text-[20px]">
                            add_box
                        </span>

                        <span>
                            + Tambah Kategori
                        </span>

                    </button>

                </div>


                <!-- Grid Kartu Kategori -->

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"
                >

                    <?php foreach ($kategoriList as $kat): ?>

                        <div
                            class="p-6 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm hover:border-blue-400'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)] hover:border-blue-500/40'
                            ?>
                            backdrop-blur-xl
                            flex flex-col justify-between
                            transition-all group"
                        >

                            <div>

                                <!-- Icon + Kode -->

                                <div
                                    class="flex items-center justify-between mb-4"
                                >

                                    <div
                                        class="w-12 h-12 rounded-xl
                                        bg-blue-500/10
                                        flex items-center justify-center
                                        text-blue-500
                                        group-hover:scale-110 transition"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[26px]"
                                        >
                                            <?= htmlspecialchars($kat['icon'] ?? 'category') ?>
                                        </span>

                                    </div>


                                    <span
                                        class="font-mono text-xs px-2.5 py-1 rounded-md
                                        <?= $isLight
                                            ? 'bg-slate-100 text-slate-600'
                                            : 'bg-white/5 text-slate-300'
                                        ?>"
                                    >
                                        <?= htmlspecialchars($kat['kode'] ?? '-') ?>
                                    </span>

                                </div>


                                <!-- Nama Kategori -->

                                <h3
                                    class="font-display font-bold text-base
                                    <?= $isLight
                                        ? 'text-slate-900 group-hover:text-blue-600'
                                        : 'text-white group-hover:text-blue-400'
                                    ?>
                                    transition mb-1"
                                >
                                    <?= htmlspecialchars($kat['nama'] ?? '-') ?>
                                </h3>


                                <!-- Jumlah Jenis Barang -->

                                <p class="text-xs text-slate-400 mb-4">

                                    <?= number_format(
                                        (int)($kat['total_aset'] ?? 0),
                                        0,
                                        ',',
                                        '.'
                                    ) ?>

                                    jenis barang terdaftar

                                </p>

                            </div>


                            <!-- Informasi Nilai -->

                            <div
                                class="pt-3 border-t
                                <?= $isLight
                                    ? 'border-slate-100'
                                    : 'border-white/5'
                                ?>"
                            >


                                <!-- Total Kuantitas -->

                                <div
                                    class="flex items-center justify-between text-xs mb-3"
                                >

                                    <span class="text-slate-400">
                                        Total Kuantitas
                                    </span>

                                    <span
                                        class="font-bold
                                        <?= $isLight
                                            ? 'text-slate-800'
                                            : 'text-white'
                                        ?>"
                                    >

                                        <?= number_format(
                                            (int)($kat['total_unit'] ?? 0),
                                            0,
                                            ',',
                                            '.'
                                        ) ?>

                                        Unit

                                    </span>

                                </div>


                                <!-- Estimasi Valuasi -->

                                <div
                                    class="flex items-center justify-between text-xs mb-4"
                                >

                                    <span class="text-slate-400">
                                        Estimasi Valuasi
                                    </span>


                                    <span
                                        class="font-bold text-blue-500"
                                    >

                                        Rp
                                        <?= number_format(
                                            (float)($kat['estimasi_nilai'] ?? 0),
                                            0,
                                            ',',
                                            '.'
                                        ) ?>

                                    </span>

                                </div>


                                <!-- Lihat Aset -->

                                <a
                                    href="?page=data-aset&theme=<?= $theme ?>"
                                    class="w-full py-2 rounded-xl text-center text-xs font-semibold
                                    <?= $isLight
                                        ? 'bg-slate-100 text-slate-700 hover:bg-blue-50 hover:text-blue-600'
                                        : 'bg-white/5 text-slate-300 hover:bg-blue-600 hover:text-white'
                                    ?>
                                    block transition"
                                >
                                    Lihat Aset Terkait →
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </main>

    </div>

</body>

</html>