<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

$namaUser =
    $_SESSION['nama']
    ?? $_SESSION['username']
    ?? 'Admin';

$currentPage = 'laporan-kerusakan';

$status = $laporan['status'] ?? 'menunggu';

$statusClass = match ($status) {

    'menunggu' =>
        'bg-amber-50 text-amber-700',

    'diverifikasi' =>
        'bg-purple-50 text-purple-700',

    'diproses' =>
        'bg-blue-50 text-blue-700',

    'selesai' =>
        'bg-emerald-50 text-emerald-700',

    'ditolak' =>
        'bg-red-50 text-red-700',

    default =>
        'bg-slate-100 text-slate-600'
};

$statusLabel = match ($status) {

    'menunggu' =>
        'Menunggu',

    'diverifikasi' =>
        'Diverifikasi',

    'diproses' =>
        'Diproses',

    'selesai' =>
        'Selesai',

    'ditolak' =>
        'Ditolak',

    default =>
        ucfirst($status)
};

?>

<!DOCTYPE html>

<html
    lang="id"
    class="<?= $isLight ? 'light' : 'dark' ?>"
>

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Detail Laporan - AssetFlow
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
        rel="stylesheet"
    >

</head>


<body
    class="
        min-h-screen
        <?= $isLight
            ? 'bg-slate-50 text-slate-900'
            : 'bg-[#0b1020] text-white'
        ?>
    "
>


<?php
require_once __DIR__ . '/../layouts/sidebar.php';
?>


<main class="ml-64 min-h-screen">

    <?php
    require_once __DIR__ . '/../layouts/topbar.php';
    ?>


    <div class="p-8 max-w-7xl mx-auto">


        <!-- BREADCRUMB -->

        <div class="mb-6">

            <a
                href="?page=laporan-kerusakan&theme=<?= urlencode($theme) ?>"
                class="
                    inline-flex
                    items-center
                    gap-2
                    text-sm
                    text-blue-600
                    hover:text-blue-700
                    font-medium
                "
            >

                <span class="material-symbols-outlined text-[19px]">
                    arrow_back
                </span>

                Kembali ke Laporan Kerusakan

            </a>

        </div>


        <!-- HEADER -->

        <div class="mb-8">

            <p
                class="
                    text-sm
                    font-semibold
                    text-blue-500
                    mb-1
                "
            >
                Detail Laporan
            </p>

            <div
                class="
                    flex
                    flex-col
                    md:flex-row
                    md:items-center
                    md:justify-between
                    gap-4
                "
            >

                <div>

                    <h1
                        class="
                            text-3xl
                            font-bold
                            <?= $isLight
                                ? 'text-slate-900'
                                : 'text-white'
                            ?>
                        "
                    >
                        <?= htmlspecialchars(
                            $laporan['judul']
                        ) ?>
                    </h1>

                    <p
                        class="
                            text-sm
                            text-slate-400
                            mt-2
                        "
                    >
                        Dilaporkan pada
                        <?= date(
                            'd M Y, H:i',
                            strtotime(
                                $laporan['tanggal_laporan']
                            )
                        ) ?>
                    </p>

                </div>


                <span
                    class="
                        inline-flex
                        w-fit
                        px-4
                        py-2
                        rounded-full
                        text-sm
                        font-semibold
                        <?= $statusClass ?>
                    "
                >

                    <?= $statusLabel ?>

                </span>

            </div>

        </div>


        <!-- GRID -->

        <div
            class="
                grid
                grid-cols-1
                lg:grid-cols-3
                gap-6
            "
        >


            <!-- KIRI -->

            <div
                class="
                    lg:col-span-2
                    space-y-6
                "
            >


                <!-- DESKRIPSI -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <h2
                        class="
                            text-lg
                            font-bold
                            mb-5
                        "
                    >
                        Deskripsi Kerusakan
                    </h2>

                    <div
                        class="
                            rounded-xl
                            p-5
                            leading-7
                            text-sm
                            <?= $isLight
                                ? 'bg-slate-50 text-slate-700'
                                : 'bg-white/5 text-slate-300'
                            ?>
                        "
                    >

                        <?= nl2br(
                            htmlspecialchars(
                                $laporan['deskripsi']
                            )
                        ) ?>

                    </div>

                </div>


                <!-- FOTO -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <h2
                        class="
                            text-lg
                            font-bold
                            mb-5
                        "
                    >
                        Foto Kerusakan
                    </h2>


                    <?php if (
                        !empty($laporan['foto'])
                    ): ?>

                        <img
                            src="public/uploads/laporan/<?= htmlspecialchars(
                                $laporan['foto']
                            ) ?>"
                            alt="Foto kerusakan"
                            class="
                                w-full
                                max-h-[500px]
                                object-contain
                                rounded-xl
                                border
                                <?= $isLight
                                    ? 'border-slate-200'
                                    : 'border-white/10'
                                ?>
                            "
                        >

                    <?php else: ?>

                        <div
                            class="
                                rounded-xl
                                p-10
                                text-center
                                <?= $isLight
                                    ? 'bg-slate-50'
                                    : 'bg-white/5'
                                ?>
                            "
                        >

                            <span
                                class="
                                    material-symbols-outlined
                                    text-5xl
                                    text-slate-300
                                "
                            >
                                image_not_supported
                            </span>

                            <p
                                class="
                                    text-sm
                                    text-slate-400
                                    mt-3
                                "
                            >
                                Tidak ada foto yang dilampirkan.
                            </p>

                        </div>

                    <?php endif; ?>

                </div>


                <!-- CATATAN ADMIN -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <h2
                        class="
                            text-lg
                            font-bold
                            mb-5
                        "
                    >
                        Catatan Admin
                    </h2>


                    <?php if (
                        !empty(
                            $laporan['catatan_admin']
                        )
                    ): ?>

                        <div
                            class="
                                p-5
                                rounded-xl
                                bg-blue-50
                                border
                                border-blue-100
                                text-blue-800
                                text-sm
                                leading-6
                            "
                        >

                            <?= nl2br(
                                htmlspecialchars(
                                    $laporan[
                                        'catatan_admin'
                                    ]
                                )
                            ) ?>

                        </div>

                    <?php else: ?>

                        <p
                            class="
                                text-sm
                                text-slate-400
                            "
                        >
                            Belum ada catatan dari Admin.
                        </p>

                    <?php endif; ?>

                </div>

            </div>


            <!-- KANAN -->

            <div class="space-y-6">


                <!-- PELAPOR -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <h2
                        class="
                            text-lg
                            font-bold
                            mb-5
                        "
                    >
                        Informasi Pelapor
                    </h2>


                    <div class="space-y-4">

                        <div>

                            <p class="text-xs text-slate-400">
                                Nama
                            </p>

                            <p class="font-semibold mt-1">
                                <?= htmlspecialchars(
                                    $laporan['nama_pelapor']
                                ) ?>
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-400">
                                Username
                            </p>

                            <p class="font-semibold mt-1">
                                <?= htmlspecialchars(
                                    $laporan['username']
                                ) ?>
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-400">
                                Jabatan
                            </p>

                            <p class="font-semibold mt-1">
                                <?= htmlspecialchars(
                                    $laporan['jabatan']
                                ) ?>
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-400">
                                Role
                            </p>

                            <p class="font-semibold mt-1 capitalize">
                                <?= htmlspecialchars(
                                    $laporan['role']
                                ) ?>
                            </p>

                        </div>

                    </div>

                </div>


                <!-- LOKASI -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <h2
                        class="
                            text-lg
                            font-bold
                            mb-5
                        "
                    >
                        Lokasi & Aset
                    </h2>


                    <div class="space-y-4">

                        <div>

                            <p class="text-xs text-slate-400">
                                Lokasi
                            </p>

                            <p class="font-semibold mt-1">
                                <?= htmlspecialchars(
                                    $laporan['nama_ruang']
                                ) ?>
                            </p>

                            <p
                                class="
                                    text-xs
                                    text-slate-400
                                    mt-1
                                "
                            >
                                <?= htmlspecialchars(
                                    $laporan['kode_lokasi']
                                ) ?>

                                ·

                                <?= htmlspecialchars(
                                    $laporan['gedung']
                                )?>

                                · Lt.
                                <?= htmlspecialchars(
                                    $laporan['lantai']
                                ) ?>
                            </p>

                        </div>


                        <div>

                            <p class="text-xs text-slate-400">
                                Aset
                            </p>

                            <?php if (
                                !empty(
                                    $laporan['nama_aset']
                                )
                            ): ?>

                                <p class="font-semibold mt-1">
                                    <?= htmlspecialchars(
                                        $laporan['nama_aset']
                                    ) ?>
                                </p>

                                <p
                                    class="
                                        text-xs
                                        text-slate-400
                                        mt-1
                                    "
                                >
                                    <?= htmlspecialchars(
                                        $laporan['kode_aset']
                                    ) ?>

                                    <?php if (
                                        !empty(
                                            $laporan['nomor_seri']
                                        )
                                    ): ?>

                                        · SN:
                                        <?= htmlspecialchars(
                                            $laporan['nomor_seri']
                                        ) ?>

                                    <?php endif; ?>

                                </p>

                            <?php else: ?>

                                <p
                                    class="
                                        text-sm
                                        text-slate-400
                                    "
                                >
                                    Tidak ada aset spesifik.
                                </p>

                            <?php endif; ?>

                        </div>

                    </div>

                </div>


                <!-- JENIS KERUSAKAN -->

                <div
                    class="
                        rounded-2xl
                        border
                        p-6
                        <?= $isLight
                            ? 'bg-white border-slate-200 shadow-sm'
                            : 'bg-[#161b2a] border-white/10'
                        ?>
                    "
                >

                    <p
                        class="
                            text-xs
                            text-slate-400
                        "
                    >
                        Jenis Kerusakan
                    </p>

                    <p
                        class="
                            font-semibold
                            mt-2
                        "
                    >
                        <?= htmlspecialchars(
                            $laporan['jenis_kerusakan']
                        ) ?>
                    </p>

                </div>


                <!-- TANGGAL SELESAI -->

                <?php if (
                    !empty(
                        $laporan['tanggal_selesai']
                    )
                ): ?>

                    <div
                        class="
                            rounded-2xl
                            border
                            p-6
                            bg-emerald-50
                            border-emerald-100
                            text-emerald-800
                        "
                    >

                        <p class="text-xs">
                            Tanggal Selesai
                        </p>

                        <p class="font-semibold mt-1">

                            <?= date(
                                'd M Y, H:i',
                                strtotime(
                                    $laporan[
                                        'tanggal_selesai'
                                    ]
                                )
                            ) ?>

                        </p>

                    </div>

                <?php endif; ?>


            </div>

        </div>

    </div>

</main>

</body>
</html>