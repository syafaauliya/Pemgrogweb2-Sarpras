    <?php

    $currentPage = 'dashboard';

    $theme = $theme ?? 'dark';
    $isLight = ($theme === 'light');

    /*
    |--------------------------------------------------------------------------
    | Pastikan data tersedia
    |--------------------------------------------------------------------------
    */

    $stats = $stats ?? [
        'total_unit' => 0,
        'kondisi_baik' => 0,
        'kondisi_pemeliharaan' => 0,
        'kondisi_rusak' => 0,
        'persen_baik' => 0,
        'persen_pemeliharaan' => 0,
        'persen_rusak' => 0,
        'estimasi_nilai' => 0,
        'tiket_servis' => 0
    ];

    $categoryStats = $categoryStats ?? [];

    $recentAssets = $recentAssets ?? [];


    /*
    |--------------------------------------------------------------------------
    | Helper format rupiah
    |--------------------------------------------------------------------------
    */

    function formatRupiahDashboard($value)
    {
        return 'Rp ' . number_format(
            (float) $value,
            0,
            ',',
            '.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Warna/icon kategori
    |--------------------------------------------------------------------------
    */

    $categoryStyles = [
        'komputer' => [
            'icon' => 'laptop_mac',
            'color' => 'blue'
        ],
        'jaringan' => [
            'icon' => 'router',
            'color' => 'indigo'
        ],
        'ac' => [
            'icon' => 'mode_fan',
            'color' => 'cyan'
        ],
        'audio' => [
            'icon' => 'videocam',
            'color' => 'emerald'
        ],
        'perabot' => [
            'icon' => 'chair',
            'color' => 'amber'
        ]
    ];

    ?>

    <!DOCTYPE html>

    <html
        class="<?= $isLight ? 'light' : 'dark' ?>"
        lang="id"
    >

    <head>

        <meta charset="utf-8">

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1.0"
        >

        <title>
            AssetFlow - Executive Dashboard SIM Sarpras
        </title>


        <!-- Google Fonts -->

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
        >

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        >

        <link
            href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
            rel="stylesheet"
        >


        <!-- Material Symbols -->

        <link
            href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
            rel="stylesheet"
        >


        <!-- Tailwind -->

        <script src="https://cdn.tailwindcss.com"></script>


        <script>

            tailwind.config = {

                darkMode: "class",

                theme: {

                    extend: {

                        colors: {

                            "primary":
                                "<?= $isLight ? '#2563eb' : '#adc6ff' ?>",

                            "primary-container":
                                "<?= $isLight ? '#3b82f6' : '#4d8eff' ?>",

                            "surface":
                                "<?= $isLight ? '#ffffff' : '#0e1321' ?>",

                            "surface-container":
                                "<?= $isLight ? '#f1f5f9' : '#1a1f2e' ?>",

                            "surface-container-high":
                                "<?= $isLight ? '#e2e8f0' : '#252a39' ?>",

                            "surface-container-low":
                                "<?= $isLight ? '#f8fafc' : '#161b2a' ?>",

                            "surface-container-lowest":
                                "<?= $isLight ? '#ffffff' : '#090e1c' ?>",

                            "tertiary":
                                "<?= $isLight ? '#059669' : '#4edea3' ?>",

                            "secondary":
                                "<?= $isLight ? '#7c3aed' : '#d0bcff' ?>",

                            "error":
                                "<?= $isLight ? '#e11d48' : '#ffb4ab' ?>",

                            "outline":
                                "<?= $isLight ? '#64748b' : '#8c909f' ?>"
                        },

                        fontFamily: {

                            sans: [
                                'Inter',
                                'sans-serif'
                            ],

                            display: [
                                'Plus Jakarta Sans',
                                'sans-serif'
                            ],

                            mono: [
                                'JetBrains Mono',
                                'monospace'
                            ]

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
        ?> font-sans min-h-screen relative overflow-x-hidden"
    >


        <!-- ===================================================== -->
        <!-- AMBIENT BACKGROUND -->
        <!-- ===================================================== -->

        <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

            <div
                class="absolute top-[-10%] left-[-10%] w-[50rem] h-[50rem] rounded-full
                <?= $isLight
                    ? 'bg-blue-400/10'
                    : 'bg-primary/10'
                ?>
                blur-[140px]"
            ></div>

            <div
                class="absolute top-[30%] right-[-15%] w-[45rem] h-[45rem] rounded-full
                <?= $isLight
                    ? 'bg-indigo-300/15'
                    : 'bg-secondary/10'
                ?>
                blur-[150px]"
            ></div>

            <div
                class="absolute bottom-[-10%] left-[20%] w-[40rem] h-[40rem] rounded-full
                <?= $isLight
                    ? 'bg-emerald-300/10'
                    : 'bg-tertiary/10'
                ?>
                blur-[130px]"
            ></div>

        </div>


        <!-- ===================================================== -->
        <!-- SIDEBAR -->
        <!-- ===================================================== -->

        <?php
        require __DIR__ . '/../layouts/sidebar.php';
        ?>


        <!-- ===================================================== -->
        <!-- CONTENT WRAPPER -->
        <!-- ===================================================== -->

        <div
            class="pl-64 flex flex-col min-h-screen relative z-10"
        >


            <!-- TOPBAR -->

            <?php
            require __DIR__ . '/../layouts/topbar.php';
            ?>


            <!-- ================================================= -->
            <!-- MAIN -->
            <!-- ================================================= -->

            <main
                class="w-full pt-20 px-8 pb-12 flex-1"
            >

                <div class="flex flex-col gap-6">


                    <!-- ================================================= -->
                    <!-- WELCOME -->
                    <!-- ================================================= -->

                    <div
                        class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 p-6 rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                        ?>
                        backdrop-blur-2xl"
                    >

                        <div class="space-y-1.5">

                            <div class="flex items-center gap-2">

                                <span
                                    class="px-2.5 py-0.5 rounded-full
                                    <?= $isLight
                                        ? 'bg-blue-50 text-blue-700 border border-blue-200'
                                        : 'bg-blue-500/10 text-blue-400 border border-blue-500/30'
                                    ?>
                                    text-xs font-semibold"
                                >
                                    Executive Command Center
                                </span>

                                <span class="text-xs text-slate-400">
                                    • Update Real-time
                                </span>

                            </div>


                            <h1
                                class="font-display text-2xl md:text-3xl font-bold
                                <?= $isLight
                                    ? 'text-slate-900'
                                    : 'text-white'
                                ?>
                                tracking-tight"
                            >
                                Selamat Datang di Portal SIM Sarpras
                            </h1>


                            <p
                                class="text-sm
                                <?= $isLight
                                    ? 'text-slate-500'
                                    : 'text-slate-400'
                                ?>
                                max-w-3xl"
                            >
                                Mencatat dan memantau stok barang,
                                jumlah nilai aset, kondisi kelayakan alat,
                                serta riwayat perawatan rutin.
                            </p>

                        </div>


                        <div
                            class="flex items-center flex-wrap gap-2.5"
                        >

                            <a
                                href="?page=laporan&theme=<?= urlencode($theme) ?>"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl
                                <?= $isLight
                                    ? 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'
                                    : 'bg-white/5 border border-white/10 text-slate-200 hover:bg-white/10'
                                ?>
                                text-xs font-semibold transition-all shadow-sm"
                            >

                                <span
                                    class="material-symbols-outlined text-[18px] text-blue-500"
                                >
                                    summarize
                                </span>

                                <span>
                                    Cetak Laporan
                                </span>

                            </a>


                            <a
                                href="?page=tambah-aset&theme=<?= urlencode($theme) ?>"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
                                bg-gradient-to-r from-blue-600 to-indigo-600
                                hover:from-blue-700 hover:to-indigo-700
                                text-white text-xs font-semibold
                                shadow-lg shadow-blue-500/30
                                transition-all hover:scale-[1.01]
                                active:scale-[0.98]"
                            >

                                <span
                                    class="material-symbols-outlined text-[20px]"
                                >
                                    add_circle
                                </span>

                                <span>
                                    + Tambah Aset Baru
                                </span>

                            </a>

                        </div>

                    </div>



                    <!-- ================================================= -->
                    <!-- KPI -->
                    <!-- ================================================= -->

                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"
                    >


                        <!-- TOTAL -->

                        <div
                            class="p-5 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-xl flex flex-col justify-between
                            group hover:border-blue-500/40 transition-all"
                        >

                            <div
                                class="flex items-center justify-between"
                            >

                                <span
                                    class="text-xs font-semibold text-slate-400"
                                >
                                    Total Aset Terdaftar
                                </span>


                                <div
                                    class="w-10 h-10 rounded-xl bg-blue-500/10
                                    flex items-center justify-center text-blue-500"
                                >

                                    <span
                                        class="material-symbols-outlined text-[22px]"
                                    >
                                        inventory
                                    </span>

                                </div>

                            </div>


                            <div class="mt-4">

                                <div
                                    class="flex items-baseline gap-2"
                                >

                                    <span
                                        class="font-display text-3xl font-extrabold
                                        <?= $isLight
                                            ? 'text-slate-900'
                                            : 'text-white'
                                        ?>"
                                    >
                                        <?= number_format(
                                            (int) $stats['total_unit']
                                        ) ?>
                                    </span>

                                    <span
                                        class="text-xs text-slate-400"
                                    >
                                        Unit
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between
                                    mt-2 pt-2 border-t
                                    <?= $isLight
                                        ? 'border-slate-100'
                                        : 'border-white/5'
                                    ?>"
                                >

                                    <span
                                        class="inline-flex items-center gap-1
                                        text-xs text-slate-400 font-semibold"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[14px]"
                                        >
                                            inventory_2
                                        </span>

                                        <?= number_format(
                                            (int) $stats['total_unit']
                                        ) ?>
                                        unit terdata

                                    </span>


                                    <span
                                        class="text-xs font-bold text-blue-500"
                                    >
                                        <?= formatRupiahDashboard(
                                            $stats['estimasi_nilai']
                                        ) ?>
                                    </span>

                                </div>


                                <div
                                    class="w-full
                                    <?= $isLight
                                        ? 'bg-slate-100'
                                        : 'bg-slate-800'
                                    ?>
                                    h-1.5 rounded-full mt-2.5 overflow-hidden"
                                >

                                    <div
                                        class="bg-gradient-to-r from-blue-500 to-indigo-600
                                        h-full rounded-full w-full"
                                    ></div>

                                </div>

                            </div>

                        </div>



                        <!-- BAIK -->

                        <div
                            class="p-5 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-xl flex flex-col justify-between
                            group hover:border-emerald-500/40 transition-all"
                        >

                            <div
                                class="flex items-center justify-between"
                            >

                                <span
                                    class="text-xs font-semibold text-slate-400"
                                >
                                    Kondisi Baik (Siap Pakai)
                                </span>


                                <div
                                    class="w-10 h-10 rounded-xl bg-emerald-500/10
                                    flex items-center justify-center text-emerald-500"
                                >

                                    <span
                                        class="material-symbols-outlined text-[22px]"
                                    >
                                        verified
                                    </span>

                                </div>

                            </div>


                            <div class="mt-4">

                                <div
                                    class="flex items-baseline gap-2"
                                >

                                    <span
                                        class="font-display text-3xl font-extrabold text-emerald-500"
                                    >
                                        <?= number_format(
                                            (int) $stats['kondisi_baik']
                                        ) ?>
                                    </span>

                                    <span
                                        class="text-xs font-bold text-emerald-500/80"
                                    >
                                        <?= $stats['persen_baik'] ?>%
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between mt-2 pt-2 border-t
                                    <?= $isLight
                                        ? 'border-slate-100'
                                        : 'border-white/5'
                                    ?>"
                                >

                                    <span
                                        class="text-xs text-slate-400"
                                    >
                                        Layak operasional harian
                                    </span>

                                    <span
                                        class="px-2 py-0.5 rounded-full
                                        bg-emerald-500/10 text-emerald-500
                                        text-[11px] font-bold"
                                    >
                                        Aktif
                                    </span>

                                </div>


                                <div
                                    class="w-full
                                    <?= $isLight
                                        ? 'bg-slate-100'
                                        : 'bg-slate-800'
                                    ?>
                                    h-1.5 rounded-full mt-2.5 overflow-hidden"
                                >

                                    <div
                                        class="bg-gradient-to-r from-emerald-500 to-teal-400
                                        h-full rounded-full"
                                        style="width: <?= min(
                                            100,
                                            max(0, (float) $stats['persen_baik'])
                                        ) ?>%;"
                                    ></div>

                                </div>

                            </div>

                        </div>



                        <!-- PEMELIHARAAN -->

                        <div
                            class="p-5 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-xl flex flex-col justify-between
                            group hover:border-indigo-500/40 transition-all"
                        >

                            <div
                                class="flex items-center justify-between"
                            >

                                <span
                                    class="text-xs font-semibold text-slate-400"
                                >
                                    Dalam Pemeliharaan / Servis
                                </span>


                                <div
                                    class="w-10 h-10 rounded-xl bg-indigo-500/10
                                    flex items-center justify-center text-indigo-500"
                                >

                                    <span
                                        class="material-symbols-outlined text-[22px]"
                                    >
                                        home_repair_service
                                    </span>

                                </div>

                            </div>


                            <div class="mt-4">

                                <div
                                    class="flex items-baseline gap-2"
                                >

                                    <span
                                        class="font-display text-3xl font-extrabold text-indigo-500"
                                    >
                                        <?= number_format(
                                            (int) $stats['kondisi_pemeliharaan']
                                        ) ?>
                                    </span>

                                    <span
                                        class="text-xs font-bold text-indigo-500/80"
                                    >
                                        <?= $stats['persen_pemeliharaan'] ?>%
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between mt-2 pt-2 border-t
                                    <?= $isLight
                                        ? 'border-slate-100'
                                        : 'border-white/5'
                                    ?>"
                                >

                                    <span
                                        class="text-xs text-slate-400"
                                    >
                                        <?= number_format(
                                            (int) $stats['kondisi_pemeliharaan']
                                        ) ?>
                                        unit proses perbaikan
                                    </span>

                                    <span
                                        class="px-2 py-0.5 rounded-full
                                        bg-indigo-500/10 text-indigo-500
                                        text-[11px] font-bold"
                                    >
                                        Tindakan
                                    </span>

                                </div>


                                <div
                                    class="w-full
                                    <?= $isLight
                                        ? 'bg-slate-100'
                                        : 'bg-slate-800'
                                    ?>
                                    h-1.5 rounded-full mt-2.5 overflow-hidden"
                                >

                                    <div
                                        class="bg-gradient-to-r from-indigo-500 to-purple-500
                                        h-full rounded-full"
                                        style="width: <?= min(
                                            100,
                                            max(0, (float) $stats['persen_pemeliharaan'])
                                        ) ?>%;"
                                    ></div>

                                </div>

                            </div>

                        </div>



                        <!-- RUSAK -->

                        <div
                            class="p-5 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-xl flex flex-col justify-between
                            group hover:border-rose-500/40 transition-all"
                        >

                            <div
                                class="flex items-center justify-between"
                            >

                                <span
                                    class="text-xs font-semibold text-slate-400"
                                >
                                    Kondisi Rusak / Afkir
                                </span>


                                <div
                                    class="w-10 h-10 rounded-xl bg-rose-500/10
                                    flex items-center justify-center text-rose-500"
                                >

                                    <span
                                        class="material-symbols-outlined text-[22px]"
                                    >
                                        warning
                                    </span>

                                </div>

                            </div>


                            <div class="mt-4">

                                <div
                                    class="flex items-baseline gap-2"
                                >

                                    <span
                                        class="font-display text-3xl font-extrabold text-rose-500"
                                    >
                                        <?= number_format(
                                            (int) $stats['kondisi_rusak']
                                        ) ?>
                                    </span>

                                    <span
                                        class="text-xs font-bold text-rose-500/80"
                                    >
                                        <?= $stats['persen_rusak'] ?>%
                                    </span>

                                </div>


                                <div
                                    class="flex items-center justify-between mt-2 pt-2 border-t
                                    <?= $isLight
                                        ? 'border-slate-100'
                                        : 'border-white/5'
                                    ?>"
                                >

                                    <span
                                        class="text-xs text-slate-400"
                                    >
                                        <?= number_format(
                                            (int) $stats['kondisi_rusak']
                                        ) ?>
                                        unit perlu ditindaklanjuti
                                    </span>

                                    <span
                                        class="px-2 py-0.5 rounded-full
                                        bg-rose-500/10 text-rose-500
                                        text-[11px] font-bold"
                                    >
                                        Perlu Audit
                                    </span>

                                </div>


                                <div
                                    class="w-full
                                    <?= $isLight
                                        ? 'bg-slate-100'
                                        : 'bg-slate-800'
                                    ?>
                                    h-1.5 rounded-full mt-2.5 overflow-hidden"
                                >

                                    <div
                                        class="bg-gradient-to-r from-rose-500 to-red-600
                                        h-full rounded-full"
                                        style="width: <?= min(
                                            100,
                                            max(0, (float) $stats['persen_rusak'])
                                        ) ?>%;"
                                    ></div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- ================================================= -->
                    <!-- DISTRIBUSI + QUICK ACTION -->
                    <!-- ================================================= -->

                    <div
                        class="grid grid-cols-1 lg:grid-cols-12 gap-6"
                    >


                        <!-- DISTRIBUSI KATEGORI -->

                        <div
                            class="lg:col-span-7 p-6 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-2xl"
                        >

                            <div
                                class="flex items-center justify-between mb-4"
                            >

                                <div>

                                    <h3
                                        class="font-display font-bold text-base
                                        <?= $isLight
                                            ? 'text-slate-900'
                                            : 'text-white'
                                        ?>"
                                    >
                                        Distribusi Aset per Kategori
                                    </h3>

                                    <p
                                        class="text-xs text-slate-400"
                                    >
                                        Total alokasi unit dan estimasi valuasi
                                        per kelompok sarpras
                                    </p>

                                </div>


                                <a
                                    href="?page=kategori&theme=<?= urlencode($theme) ?>"
                                    class="text-xs font-semibold text-blue-500
                                    hover:underline flex items-center gap-1"
                                >
                                    Lihat Semua

                                    <span
                                        class="material-symbols-outlined text-[14px]"
                                    >
                                        arrow_forward
                                    </span>

                                </a>

                            </div>


                            <div class="space-y-3.5">

                                <?php if (empty($categoryStats)): ?>

                                    <div
                                        class="py-8 text-center
                                        text-sm text-slate-400"
                                    >

                                        <span
                                            class="material-symbols-outlined text-3xl mb-2"
                                        >
                                            inventory_2
                                        </span>

                                        <p>
                                            Belum ada data kategori aset.
                                        </p>

                                    </div>

                                <?php else: ?>


                                    <?php foreach (
                                        array_slice($categoryStats, 0, 6)
                                        as $category
                                    ): ?>

                                        <?php

                                        $namaKategori =
                                            $category['nama']
                                            ?? 'Tanpa Kategori';

                                        $totalUnitKategori =
                                            (int) (
                                                $category['total_unit']
                                                ?? 0
                                            );

                                        $persentaseKategori =
                                            (float) (
                                                $category['persentase']
                                                ?? 0
                                            );

                                        $iconKategori =
                                            $category['icon']
                                            ?? 'inventory_2';

                                        $colorKategori =
                                            'blue';

                                        $namaLower =
                                            strtolower(
                                                $namaKategori
                                            );

                                        foreach (
                                            $categoryStyles
                                            as $keyword => $style
                                        ) {

                                            if (
                                                strpos(
                                                    $namaLower,
                                                    $keyword
                                                ) !== false
                                            ) {

                                                $iconKategori =
                                                    $style['icon'];

                                                $colorKategori =
                                                    $style['color'];

                                                break;
                                            }
                                        }

                                        $persentaseKategori =
                                            min(
                                                100,
                                                max(
                                                    0,
                                                    $persentaseKategori
                                                )
                                            );

                                        ?>


                                        <div>

                                            <div
                                                class="flex justify-between
                                                text-xs mb-1"
                                            >

                                                <span
                                                    class="font-medium
                                                    flex items-center gap-1.5"
                                                >

                                                    <span
                                                        class="material-symbols-outlined
                                                        text-[16px]
                                                        text-<?= $colorKategori ?>-500"
                                                    >
                                                        <?= htmlspecialchars(
                                                            $iconKategori
                                                        ) ?>
                                                    </span>

                                                    <?= htmlspecialchars(
                                                        $namaKategori
                                                    ) ?>

                                                </span>


                                                <span
                                                    class="font-mono font-semibold"
                                                >
                                                    <?= number_format(
                                                        $totalUnitKategori
                                                    ) ?>
                                                    Unit
                                                    (<?= $persentaseKategori ?>%)
                                                </span>

                                            </div>


                                            <div
                                                class="w-full
                                                <?= $isLight
                                                    ? 'bg-slate-200/60'
                                                    : 'bg-slate-800'
                                                ?>
                                                h-2 rounded-full overflow-hidden"
                                            >

                                                <div
                                                    class="bg-<?= $colorKategori ?>-500
                                                    h-full rounded-full"
                                                    style="width: <?= $persentaseKategori ?>%;"
                                                ></div>

                                            </div>

                                        </div>

                                    <?php endforeach; ?>


                                <?php endif; ?>

                            </div>

                        </div>



                        <!-- QUICK ACTION -->

                        <div
                            class="lg:col-span-5 p-6 rounded-2xl
                            <?= $isLight
                                ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                                : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                            ?>
                            backdrop-blur-2xl"
                        >

                            <div class="mb-4">

                                <h3
                                    class="font-display font-bold text-base
                                    <?= $isLight
                                        ? 'text-slate-900'
                                        : 'text-white'
                                    ?>"
                                >
                                    Aksi Cepat & Navigasi Modul
                                </h3>

                                <p
                                    class="text-xs text-slate-400"
                                >
                                    Pintasan praktis untuk mengakses fitur
                                    operasional harian
                                </p>

                            </div>


                            <div
                                class="grid grid-cols-2 gap-3"
                            >


                                <!-- DATA ASET -->

                                <a
                                    href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                                    class="p-4 rounded-xl
                                    <?= $isLight
                                        ? 'bg-slate-50 border border-slate-200 hover:border-blue-500 hover:bg-white'
                                        : 'bg-white/5 border border-white/10 hover:border-blue-500 hover:bg-white/10'
                                    ?>
                                    transition-all group flex flex-col justify-between"
                                >

                                    <div
                                        class="w-9 h-9 rounded-lg
                                        bg-blue-500/10 flex items-center
                                        justify-center text-blue-500 mb-2"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[20px]"
                                        >
                                            inventory_2
                                        </span>

                                    </div>


                                    <div>

                                        <h4
                                            class="text-xs font-bold
                                            <?= $isLight
                                                ? 'text-slate-800'
                                                : 'text-white'
                                            ?>
                                            group-hover:text-blue-500 transition"
                                        >
                                            Data Aset
                                        </h4>


                                        <p
                                            class="text-[10px] text-slate-400"
                                        >
                                            <?= number_format(
                                                (int) $stats['total_unit']
                                            ) ?>
                                            Unit terdaftar
                                        </p>

                                    </div>

                                </a>



                                <!-- TAMBAH ASET -->

                                <a
                                    href="?page=tambah-aset&theme=<?= urlencode($theme) ?>"
                                    class="p-4 rounded-xl
                                    <?= $isLight
                                        ? 'bg-slate-50 border border-slate-200 hover:border-blue-500 hover:bg-white'
                                        : 'bg-white/5 border border-white/10 hover:border-blue-500 hover:bg-white/10'
                                    ?>
                                    transition-all group flex flex-col justify-between"
                                >

                                    <div
                                        class="w-9 h-9 rounded-lg
                                        bg-emerald-500/10
                                        flex items-center justify-center
                                        text-emerald-500 mb-2"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[20px]"
                                        >
                                            add_box
                                        </span>

                                    </div>


                                    <div>

                                        <h4
                                            class="text-xs font-bold
                                            <?= $isLight
                                                ? 'text-slate-800'
                                                : 'text-white'
                                            ?>
                                            group-hover:text-blue-500 transition"
                                        >
                                            Tambah Aset
                                        </h4>

                                        <p
                                            class="text-[10px] text-slate-400"
                                        >
                                            Registrasi aset baru
                                        </p>

                                    </div>

                                </a>



                                <!-- LOKASI -->

                                <a
                                    href="?page=lokasi&theme=<?= urlencode($theme) ?>"
                                    class="p-4 rounded-xl
                                    <?= $isLight
                                        ? 'bg-slate-50 border border-slate-200 hover:border-blue-500 hover:bg-white'
                                        : 'bg-white/5 border border-white/10 hover:border-blue-500 hover:bg-white/10'
                                    ?>
                                    transition-all group flex flex-col justify-between"
                                >

                                    <div
                                        class="w-9 h-9 rounded-lg
                                        bg-indigo-500/10
                                        flex items-center justify-center
                                        text-indigo-500 mb-2"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[20px]"
                                        >
                                            location_on
                                        </span>

                                    </div>


                                    <div>

                                        <h4
                                            class="text-xs font-bold
                                            <?= $isLight
                                                ? 'text-slate-800'
                                                : 'text-white'
                                            ?>
                                            group-hover:text-blue-500 transition"
                                        >
                                            Lokasi & Ruang
                                        </h4>

                                        <p
                                            class="text-[10px] text-slate-400"
                                        >
                                            Kelola lokasi aset
                                        </p>

                                    </div>

                                </a>



                                <!-- LAPORAN -->

                                <a
                                    href="?page=laporan&theme=<?= urlencode($theme) ?>"
                                    class="p-4 rounded-xl
                                    <?= $isLight
                                        ? 'bg-slate-50 border border-slate-200 hover:border-blue-500 hover:bg-white'
                                        : 'bg-white/5 border border-white/10 hover:border-blue-500 hover:bg-white/10'
                                    ?>
                                    transition-all group flex flex-col justify-between"
                                >

                                    <div
                                        class="w-9 h-9 rounded-lg
                                        bg-amber-500/10
                                        flex items-center justify-center
                                        text-amber-500 mb-2"
                                    >

                                        <span
                                            class="material-symbols-outlined text-[20px]"
                                        >
                                            summarize
                                        </span>

                                    </div>


                                    <div>

                                        <h4
                                            class="text-xs font-bold
                                            <?= $isLight
                                                ? 'text-slate-800'
                                                : 'text-white'
                                            ?>
                                            group-hover:text-blue-500 transition"
                                        >
                                            Laporan Audit
                                        </h4>

                                        <p
                                            class="text-[10px] text-slate-400"
                                        >
                                            Ekspor rekapitulasi
                                        </p>

                                    </div>

                                </a>

                            </div>

                        </div>

                    </div>



                    <!-- ================================================= -->
                    <!-- AKTIVITAS TERBARU -->
                    <!-- ================================================= -->

                    <div
                        class="rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                        ?>
                        backdrop-blur-2xl p-6"
                    >

                        <div
                            class="flex items-center justify-between mb-4"
                        >

                            <div>

                                <h3
                                    class="font-display font-bold text-base
                                    <?= $isLight
                                        ? 'text-slate-900'
                                        : 'text-white'
                                    ?>"
                                >
                                    Aktivitas & Logistik Terbaru
                                </h3>

                                <p
                                    class="text-xs text-slate-400"
                                >
                                    Data aset terbaru dari database
                                </p>

                            </div>


                            <a
                                href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                                class="text-xs font-semibold
                                text-blue-500 hover:underline"
                            >
                                Lihat Semua Aset →
                            </a>

                        </div>



                        <div class="overflow-x-auto">

                            <table
                                class="w-full text-left border-collapse text-xs"
                            >

                                <thead>

                                    <tr
                                        class="<?= $isLight
                                            ? 'bg-slate-50/80 border-b border-slate-200/70 text-slate-500'
                                            : 'bg-white/[0.03] border-b border-white/10 text-slate-400'
                                        ?>
                                        uppercase font-mono"
                                    >

                                        <th class="py-3 px-4">
                                            Kode Aset
                                        </th>

                                        <th class="py-3 px-4">
                                            Nama Perangkat
                                        </th>

                                        <th class="py-3 px-4">
                                            Ruangan
                                        </th>

                                        <th class="py-3 px-4">
                                            Kondisi
                                        </th>

                                        <th class="py-3 px-4">
                                            Tanggal Pengadaan
                                        </th>

                                        <th class="py-3 px-4 text-right">
                                            PIC
                                        </th>

                                    </tr>

                                </thead>


                                <tbody
                                    class="divide-y
                                    <?= $isLight
                                        ? 'divide-slate-200/60 text-slate-700'
                                        : 'divide-white/5 text-slate-300'
                                    ?>"
                                >

                                    <?php if (empty($recentAssets)): ?>

                                        <tr>

                                            <td
                                                colspan="6"
                                                class="py-8 text-center
                                                text-slate-400"
                                            >

                                                <span
                                                    class="material-symbols-outlined text-3xl"
                                                >
                                                    inventory_2
                                                </span>

                                                <p class="mt-2">
                                                    Belum ada data aset.
                                                </p>

                                            </td>

                                        </tr>

                                    <?php else: ?>


                                        <?php foreach (
                                            array_slice(
                                                $recentAssets,
                                                0,
                                                5
                                            ) as $item
                                        ): ?>

                                            <?php

                                            $kondisi =
                                                strtolower(
                                                    trim(
                                                        $item['kondisi']
                                                        ?? ''
                                                    )
                                                );

                                            $kondisiClass =
                                                $kondisi === 'baik'
                                                    ? 'bg-emerald-500/10 text-emerald-500'
                                                    : (
                                                        in_array(
                                                            $kondisi,
                                                            [
                                                                'servis',
                                                                'inspeksi',
                                                                'pemeliharaan'
                                                            ],
                                                            true
                                                        )
                                                            ? 'bg-indigo-500/10 text-indigo-500'
                                                            : 'bg-amber-500/10 text-amber-500'
                                                    );

                                            ?>


                                            <tr
                                                class="hover:bg-blue-500/5
                                                transition-colors"
                                            >

                                                <td
                                                    class="py-3 px-4
                                                    font-mono font-bold text-blue-500"
                                                >
                                                    <?= htmlspecialchars(
                                                        $item['kode_aset']
                                                        ?? '-'
                                                    ) ?>
                                                </td>


                                                <td
                                                    class="py-3 px-4 font-semibold"
                                                >
                                                    <?= htmlspecialchars(
                                                        $item['nama_aset']
                                                        ?? '-'
                                                    ) ?>
                                                </td>


                                                <td
                                                    class="py-3 px-4"
                                                >
                                                    <?= htmlspecialchars(
                                                        $item['ruang']
                                                        ?? '-'
                                                    ) ?>
                                                </td>


                                                <td
                                                    class="py-3 px-4"
                                                >

                                                    <span
                                                        class="px-2 py-0.5
                                                        rounded-full text-[11px]
                                                        font-semibold
                                                        <?= $kondisiClass ?>"
                                                    >
                                                        <?= htmlspecialchars(
                                                            ucfirst(
                                                                $item['kondisi']
                                                                ?? '-'
                                                            )
                                                        ) ?>
                                                    </span>

                                                </td>


                                                <td
                                                    class="py-3 px-4 text-slate-400"
                                                >

                                                    <?= !empty(
                                                        $item['tanggal_pengadaan']
                                                    )
                                                        ? htmlspecialchars(
                                                            date(
                                                                'd-m-Y',
                                                                strtotime(
                                                                    $item['tanggal_pengadaan']
                                                                )
                                                            )
                                                        )
                                                        : '-'
                                                    ?>

                                                </td>


                                                <td
                                                    class="py-3 px-4
                                                    text-right font-medium"
                                                >
                                                    <?= htmlspecialchars(
                                                        $item['pic_nama']
                                                        ?? '-'
                                                    ) ?>
                                                </td>

                                            </tr>

                                        <?php endforeach; ?>


                                    <?php endif; ?>

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>

            </main>

        </div>

                <?php if (isset($_GET['success']) && $_GET['success'] === 'login'): ?>

    <script>

        alert(
            'Login Berhasil!\n\n' +
            'Selamat datang di AssetFlow.'
        );

        // Hapus parameter success dari URL
        window.history.replaceState(
            {},
            document.title,
            'index.php?page=dashboard'
        );

    </script>

    <?php endif; ?>                        

    </body>

    </html>