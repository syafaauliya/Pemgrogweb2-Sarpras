<?php

$currentPage = 'laporan';

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

/*
|--------------------------------------------------------------------------
| Nilai default
|--------------------------------------------------------------------------
| Data ini berasal dari LaporanController.
| Default digunakan agar halaman tidak error jika data kosong.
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

$totalNilai = $totalNilai ?? 0;

$laporanRuangan = $laporanRuangan ?? [];


/*
|--------------------------------------------------------------------------
| Format Rupiah
|--------------------------------------------------------------------------
*/

function formatRupiahLaporan($angka)
{
    return 'Rp ' . number_format(
        (float) $angka,
        0,
        ',',
        '.'
    );
}
?>

<!DOCTYPE html>
<html class="<?= $isLight ? 'light' : 'dark' ?>" lang="id">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        AssetFlow - Laporan Audit Inventaris & Sarpras
    </title>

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


    <!-- Ambient Glow Lights -->

    <div
        class="fixed inset-0 pointer-events-none z-0 overflow-hidden"
    >

        <div
            class="absolute top-[-10%] left-[-10%] w-[50rem] h-[50rem] rounded-full <?= $isLight
                ? 'bg-blue-400/10'
                : 'bg-primary/10'
            ?> blur-[140px]"
        ></div>

        <div
            class="absolute top-[30%] right-[-15%] w-[45rem] h-[45rem] rounded-full <?= $isLight
                ? 'bg-indigo-300/15'
                : 'bg-secondary/10'
            ?> blur-[150px]"
        ></div>

    </div>


    <!-- Sidebar -->

    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>


    <div
        class="pl-64 flex flex-col min-h-screen relative z-10"
    >


        <!-- Topbar -->

        <?php require __DIR__ . '/../layouts/topbar.php'; ?>


        <main
            class="w-full pt-20 px-8 pb-12 flex-1"
        >

            <div class="flex flex-col gap-6">


                <!-- =====================================================
                     HEADER
                ====================================================== -->

                <div
                    class="flex flex-col xl:flex-row xl:items-center justify-between gap-4 p-6 rounded-2xl <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                    ?> backdrop-blur-2xl"
                >

                    <div class="space-y-1.5">

                        <nav
                            class="flex items-center gap-2 text-xs text-slate-400 mb-1"
                        >

                            <a
                                href="?page=dashboard&theme=<?= urlencode($theme) ?>"
                                class="hover:text-blue-500"
                            >
                                Dashboard
                            </a>

                            <span
                                class="material-symbols-outlined text-[14px]"
                            >
                                chevron_right
                            </span>

                            <span class="text-blue-500 font-semibold">
                                Laporan & Audit Sarpras
                            </span>

                        </nav>


                        <h1
                            class="font-display text-2xl md:text-3xl font-bold <?= $isLight
                                ? 'text-slate-900'
                                : 'text-white'
                            ?> tracking-tight"
                        >
                            Laporan Rekapitulasi & Audit Fisik
                        </h1>


                        <p
                            class="text-sm <?= $isLight
                                ? 'text-slate-500'
                                : 'text-slate-400'
                            ?> max-w-3xl"
                        >
                            Rekapitulasi data aset berdasarkan kondisi,
                            nilai perolehan, serta distribusi aset
                            berdasarkan ruangan.
                        </p>

                    </div>


                    <div class="flex items-center gap-2.5">

                        <button
                            onclick="window.print()"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-semibold shadow-lg shadow-blue-500/30 transition-all hover:scale-[1.01]"
                        >

                            <span
                                class="material-symbols-outlined text-[18px]"
                            >
                                print
                            </span>

                            <span>
                                Cetak PDF / Print
                            </span>

                        </button>

                    </div>

                </div>


                <!-- =====================================================
                     SUMMARY METRICS
                ====================================================== -->

                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4"
                >


                    <!-- Total Nilai -->

                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400 font-semibold"
                        >
                            Total Valuasi Pengadaan
                        </span>

                        <div
                            class="font-display text-2xl font-bold text-blue-500 mt-2"
                        >
                            <?= formatRupiahLaporan($totalNilai) ?>
                        </div>

                        <p
                            class="text-[11px] text-slate-400 mt-1"
                        >
                            Akumulasi nilai seluruh aset terdata
                        </p>

                    </div>


                    <!-- Kondisi Baik -->

                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400 font-semibold"
                        >
                            Indeks Kelayakan Sarpras
                        </span>

                        <div
                            class="font-display text-2xl font-bold text-emerald-500 mt-2"
                        >
                            <?= number_format(
                                (float) $stats['persen_baik'],
                                1
                            ) ?>%
                        </div>

                        <p
                            class="text-[11px] text-slate-400 mt-1"
                        >
                            <?= (int) $stats['kondisi_baik'] ?>
                            unit dalam kondisi baik
                        </p>

                    </div>


                    <!-- Pemeliharaan -->

                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400 font-semibold"
                        >
                            Aset Dalam Pemeliharaan
                        </span>

                        <div
                            class="font-display text-2xl font-bold text-indigo-500 mt-2"
                        >
                            <?= (int) $stats['kondisi_pemeliharaan'] ?>
                            Unit
                        </div>

                        <p
                            class="text-[11px] text-slate-400 mt-1"
                        >
                            Data aset yang membutuhkan pemeliharaan
                        </p>

                    </div>


                    <!-- Rusak -->

                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400 font-semibold"
                        >
                            Aset Rusak / Afkir
                        </span>

                        <div
                            class="font-display text-2xl font-bold text-rose-500 mt-2"
                        >
                            <?= (int) $stats['kondisi_rusak'] ?>
                            Unit
                        </div>

                        <p
                            class="text-[11px] text-slate-400 mt-1"
                        >
                            Aset dengan kondisi rusak atau afkir
                        </p>

                    </div>

                </div>


                <!-- =====================================================
                     TABEL REKAPITULASI RUANGAN
                ====================================================== -->

                <div
                    class="rounded-2xl <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                    ?> backdrop-blur-2xl p-6"
                >

                    <div
                        class="flex items-center justify-between mb-4"
                    >

                        <h3
                            class="font-display font-bold text-base <?= $isLight
                                ? 'text-slate-900'
                                : 'text-white'
                            ?>"
                        >
                            Rekapitulasi Fisik Sarana per Ruangan
                        </h3>

                        <span
                            class="text-xs text-slate-400"
                        >
                            Data Aktual Database
                        </span>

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
                                    ?> uppercase font-mono"
                                >

                                    <th class="py-3 px-4">
                                        Nama Ruangan & Gedung
                                    </th>

                                    <th class="py-3 px-4">
                                        Penanggung Jawab (PIC)
                                    </th>

                                    <th class="py-3 px-4 text-center">
                                        Total Unit
                                    </th>

                                    <th class="py-3 px-4 text-center">
                                        Kondisi Baik
                                    </th>

                                    <th class="py-3 px-4 text-center">
                                        Dalam Servis
                                    </th>

                                    <th class="py-3 px-4 text-center">
                                        Rusak / Afkir
                                    </th>

                                    <th class="py-3 px-4 text-right">
                                        Tingkat Kesiapan
                                    </th>

                                </tr>

                            </thead>


                            <tbody
                                class="divide-y <?= $isLight
                                    ? 'divide-slate-200/60 text-slate-700'
                                    : 'divide-white/5 text-slate-300'
                                ?>"
                            >


                                <?php if (empty($laporanRuangan)): ?>

                                    <tr>

                                        <td
                                            colspan="7"
                                            class="py-10 text-center text-slate-400"
                                        >

                                            <div
                                                class="flex flex-col items-center gap-2"
                                            >

                                                <span
                                                    class="material-symbols-outlined text-4xl opacity-40"
                                                >
                                                    inventory_2
                                                </span>

                                                <span>
                                                    Belum ada data aset
                                                    berdasarkan ruangan.
                                                </span>

                                            </div>

                                        </td>

                                    </tr>

                                <?php else: ?>


                                    <?php foreach ($laporanRuangan as $laporan): ?>

                                        <?php

                                        $kesiapan =
                                            (float) (
                                                $laporan['tingkat_kesiapan']
                                                ?? 0
                                            );

                                        $kesiapanClass =
                                            $kesiapan >= 80
                                                ? 'text-emerald-500'
                                                : (
                                                    $kesiapan >= 60
                                                        ? 'text-amber-500'
                                                        : 'text-rose-500'
                                                );

                                        ?>

                                        <tr
                                            class="hover:bg-blue-500/5 transition-colors"
                                        >

                                            <td class="py-3 px-4">

                                                <div
                                                    class="font-semibold <?= $isLight
                                                        ? 'text-slate-900'
                                                        : 'text-white'
                                                    ?>"
                                                >

                                                    <?= htmlspecialchars(
                                                        $laporan['nama_ruang']
                                                        ?? '-'
                                                    ) ?>

                                                </div>

                                                <div
                                                    class="text-[10px] text-slate-400 mt-1"
                                                >

                                                    <?= htmlspecialchars(
                                                        $laporan['kode']
                                                        ?? '-'
                                                    ) ?>

                                                    •

                                                    <?= htmlspecialchars(
                                                        $laporan['gedung']
                                                        ?? '-'
                                                    ) ?>

                                                    Lt.

                                                    <?= htmlspecialchars(
                                                        $laporan['lantai']
                                                        ?? '-'
                                                    ) ?>

                                                </div>

                                            </td>


                                            <td class="py-3 px-4">

                                                <?= htmlspecialchars(
                                                    $laporan['pic_nama']
                                                    ?? '-'
                                                ) ?>

                                            </td>


                                            <td
                                                class="py-3 px-4 text-center font-bold"
                                            >

                                                <?= (int) (
                                                    $laporan['total_unit']
                                                    ?? 0
                                                ) ?>

                                            </td>


                                            <td
                                                class="py-3 px-4 text-center text-emerald-500 font-bold"
                                            >

                                                <?= (int) (
                                                    $laporan['kondisi_baik']
                                                    ?? 0
                                                ) ?>

                                            </td>


                                            <td
                                                class="py-3 px-4 text-center text-indigo-500 font-bold"
                                            >

                                                <?= (int) (
                                                    $laporan['kondisi_pemeliharaan']
                                                    ?? 0
                                                ) ?>

                                            </td>


                                            <td
                                                class="py-3 px-4 text-center text-rose-500 font-bold"
                                            >

                                                <?= (int) (
                                                    $laporan['kondisi_rusak']
                                                    ?? 0
                                                ) ?>

                                            </td>


                                            <td
                                                class="py-3 px-4 text-right font-bold <?= $kesiapanClass ?>"
                                            >

                                                <?= number_format(
                                                    $kesiapan,
                                                    1
                                                ) ?>%

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>


                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>


                <!-- =====================================================
                     RINGKASAN TOTAL
                ====================================================== -->

                <div
                    class="grid grid-cols-1 md:grid-cols-3 gap-4"
                >

                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400"
                        >
                            Total Unit Aset
                        </span>

                        <div
                            class="font-display text-2xl font-bold mt-2"
                        >
                            <?= (int) $stats['total_unit'] ?>
                            <span
                                class="text-sm font-normal text-slate-400"
                            >
                                Unit
                            </span>
                        </div>

                    </div>


                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400"
                        >
                            Total Ruangan
                        </span>

                        <div
                            class="font-display text-2xl font-bold mt-2"
                        >
                            <?= count($laporanRuangan) ?>

                            <span
                                class="text-sm font-normal text-slate-400"
                            >
                                Ruangan
                            </span>
                        </div>

                    </div>


                    <div
                        class="p-5 rounded-2xl <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?> backdrop-blur-xl"
                    >

                        <span
                            class="text-xs text-slate-400"
                        >
                            Total Nilai Aset
                        </span>

                        <div
                            class="font-display text-xl font-bold text-blue-500 mt-2"
                        >
                            <?= formatRupiahLaporan($totalNilai) ?>
                        </div>

                    </div>

                </div>


            </div>

        </main>

    </div>


    <!-- =========================================================
         PRINT STYLE
    ========================================================== -->

    <style>

        @media print {

            body {
                background: white !important;
                color: black !important;
            }

            body > div.fixed,
            aside,
            nav,
            button {
                display: none !important;
            }

            .pl-64 {
                padding-left: 0 !important;
            }

            main {
                padding-top: 20px !important;
                padding-left: 20px !important;
                padding-right: 20px !important;
            }

            .backdrop-blur-2xl,
            .backdrop-blur-xl {
                background: white !important;
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }

        }

    </style>


</body>

</html>