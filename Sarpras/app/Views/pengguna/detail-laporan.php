<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

function eDetail($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$status = $laporan['status'] ?? 'menunggu';

$statusStyles = [
    'menunggu'    => 'bg-amber-100 text-amber-700',
    'diverifikasi'=> 'bg-purple-100 text-purple-700',
    'diproses'    => 'bg-blue-100 text-blue-700',
    'selesai'     => 'bg-emerald-100 text-emerald-700',
    'ditolak'     => 'bg-red-100 text-red-700'
];

$statusLabels = [
    'menunggu'     => 'Menunggu',
    'diverifikasi' => 'Diverifikasi',
    'diproses'     => 'Diproses',
    'selesai'      => 'Selesai',
    'ditolak'      => 'Ditolak'
];

$statusClass = $statusStyles[$status]
    ?? 'bg-slate-100 text-slate-600';

$statusLabel = $statusLabels[$status]
    ?? ucfirst($status);

$namaUser = $_SESSION['nama']
    ?? $_SESSION['username']
    ?? 'Pengguna';

// Pastikan variabel tersedia meskipun belum ada notifikasi.
$notifikasiLaporan = $notifikasiLaporan ?? [];
?>

<!DOCTYPE html>
<html lang="id" class="<?= $isLight ? 'light' : 'dark' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Laporan - AssetFlow</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
        rel="stylesheet"
    >
</head>

<body class="min-h-screen font-['Inter'] <?= $isLight
    ? 'bg-slate-50 text-slate-800'
    : 'bg-[#0a0f1d] text-slate-100'
?>">

<header class="h-16 px-6 flex items-center justify-between border-b <?= $isLight
    ? 'bg-white border-slate-200'
    : 'bg-[#111827] border-white/10'
?>">

    <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold">
            AF
        </div>

        <div>
            <p class="font-bold">AssetFlow</p>
            <p class="text-xs text-slate-400">SIM Sarpras</p>
        </div>
    </div>

    <div class="flex items-center gap-3">
        <a
            href="index.php?page=detail-laporan-pengguna&id=<?= (int) $laporan['id'] ?>&theme=<?= $isLight ? 'dark' : 'light' ?>"
            class="px-3 py-2 rounded-xl border text-sm <?= $isLight
                ? 'border-slate-200'
                : 'border-white/10'
            ?>"
        >
            <?= $isLight ? 'Mode Light' : 'Mode Dark' ?>
        </a>

        <span class="text-sm font-semibold">
            <?= eDetail($namaUser) ?>
        </span>
    </div>
</header>

<main class="max-w-5xl mx-auto px-5 py-8">

    <a
        href="index.php?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>"
        class="inline-flex items-center gap-2 text-sm font-semibold text-blue-500 mb-6"
    >
        <span class="material-symbols-outlined">arrow_back</span>
        Kembali ke Dashboard
    </a>

    <!-- DETAIL LAPORAN -->
    <section class="rounded-2xl border overflow-hidden <?= $isLight
        ? 'bg-white border-slate-200 shadow-sm'
        : 'bg-[#161b2a] border-white/10'
    ?>">

        <div class="p-6 border-b <?= $isLight
            ? 'border-slate-200'
            : 'border-white/10'
        ?>">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <p class="text-sm text-blue-500 font-semibold mb-2">
                        Detail Laporan Kerusakan
                    </p>

                    <h1 class="text-2xl font-bold">
                        <?= eDetail($laporan['judul']) ?>
                    </h1>

                    <p class="text-sm text-slate-400 mt-2">
                        <?= eDetail(date(
                            'd M Y, H:i',
                            strtotime($laporan['tanggal_laporan'])
                        )) ?>
                    </p>
                </div>

                <span class="px-3 py-2 rounded-full text-sm font-semibold w-fit <?= $statusClass ?>">
                    <?= eDetail($statusLabel) ?>
                </span>

            </div>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- DESKRIPSI -->
            <div class="md:col-span-2">
                <h2 class="font-bold mb-3">Deskripsi Kerusakan</h2>

                <div class="rounded-xl p-4 whitespace-pre-line leading-7 <?= $isLight
                    ? 'bg-slate-50'
                    : 'bg-white/5'
                ?>">
                    <?= eDetail($laporan['deskripsi']) ?>
                </div>
            </div>

            <!-- INFORMASI LAPORAN -->
            <div>
                <h2 class="font-bold mb-3">Informasi Laporan</h2>

                <dl class="space-y-4 text-sm">

                    <div>
                        <dt class="text-slate-400">Jenis Kerusakan</dt>
                        <dd class="font-medium mt-1">
                            <?= eDetail($laporan['jenis_kerusakan']) ?>
                        </dd>
                    </div>

                    <div>
                        <dt class="text-slate-400">Lokasi</dt>
                        <dd class="font-medium mt-1">
                            <?= eDetail($laporan['nama_ruang']) ?>
                        </dd>
                    </div>

                    <?php if (!empty($laporan['gedung'])): ?>
                        <div>
                            <dt class="text-slate-400">Gedung</dt>
                            <dd class="font-medium mt-1">
                                <?= eDetail($laporan['gedung']) ?>
                            </dd>
                        </div>
                    <?php endif; ?>

                    <div>
                        <dt class="text-slate-400">Aset</dt>
                        <dd class="font-medium mt-1">
                            <?= eDetail(
                                $laporan['nama_aset']
                                ?: 'Tidak terkait aset tertentu'
                            ) ?>
                        </dd>
                    </div>

                    <?php if (!empty($laporan['tanggal_selesai'])): ?>
                        <div>
                            <dt class="text-slate-400">Tanggal Selesai</dt>
                            <dd class="font-medium mt-1">
                                <?= eDetail(date(
                                    'd M Y, H:i',
                                    strtotime($laporan['tanggal_selesai'])
                                )) ?>
                            </dd>
                        </div>
                    <?php endif; ?>

                </dl>
            </div>

            <!-- CATATAN ADMIN -->
            <div class="min-w-0">
                <h2 class="font-bold text-sm mb-2">Catatan Admin</h2>

                <?php if (trim((string) ($laporan['catatan_admin'] ?? '')) !== ''): ?>

                    <div class="rounded-lg border p-3 text-sm leading-5 <?= $isLight
                        ? 'bg-blue-50 border-blue-100'
                        : 'bg-blue-500/10 border-blue-400/20'
                    ?>">

                        <div class="flex items-center gap-2 text-blue-500 font-semibold mb-2">
                            <span class="material-symbols-outlined text-lg">comment</span>
                            <span>Informasi dari Admin</span>
                        </div>

                        <p class="text-sm leading-5 break-words">
                            <?= eDetail($laporan['catatan_admin']) ?>
                        </p>
                    </div>

                <?php else: ?>

                    <div class="rounded-lg p-3 text-sm leading-5 <?= $isLight
                        ? 'bg-slate-50'
                        : 'bg-white/5'
                    ?>">
                        Belum ada catatan dari admin untuk laporan ini.
                    </div>

                <?php endif; ?>
            </div>

            <!-- FOTO KERUSAKAN -->
            <?php if (!empty($laporan['foto'])): ?>

                <div class="md:col-span-2">
                    <h2 class="font-bold mb-3">Foto Kerusakan</h2>

                    <?php
                    $fotoPath = ltrim(
                        (string) $laporan['foto'],
                        '/'
                    );

                    if (strpos($fotoPath, 'public/') !== 0) {
                        $fotoPath = 'public/uploads/laporan/'
                            . basename($fotoPath);
                    }
                    ?>

                    <img
                        src="<?= eDetail($fotoPath) ?>"
                        alt="Foto kerusakan"
                        class="max-w-full max-h-[450px] rounded-xl object-contain border <?= $isLight
                            ? 'border-slate-200'
                            : 'border-white/10'
                        ?>"
                    >
                </div>

            <?php endif; ?>

        </div>
    </section>


    <!-- NOTIFIKASI PERKEMBANGAN LAPORAN -->
    <section class="mt-6 rounded-2xl border p-6 <?= $isLight
        ? 'bg-white border-slate-200 shadow-sm'
        : 'bg-[#161b2a] border-white/10'
    ?>">

        <div class="flex items-center gap-3 mb-5">
            <span class="material-symbols-outlined text-blue-500 text-2xl">
                notifications
            </span>

            <div>
                <h2 class="text-lg font-bold">
                    Notifikasi Perkembangan Laporan
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Informasi perubahan status laporan kerusakan.
                </p>
            </div>
        </div>

        <?php if (empty($notifikasiLaporan)): ?>

            <div class="rounded-xl p-4 <?= $isLight
                ? 'bg-slate-50'
                : 'bg-white/5'
            ?>">
                <p class="text-sm text-slate-400">
                    Belum ada notifikasi untuk laporan ini.
                </p>
            </div>

        <?php else: ?>

            <div class="space-y-3">

                <?php foreach ($notifikasiLaporan as $notif): ?>

                    <article class="rounded-xl border p-4 <?= $isLight
                        ? 'border-slate-200 bg-slate-50'
                        : 'border-white/10 bg-white/5'
                    ?>">

                        <div class="flex flex-wrap items-center justify-between gap-2">

                            <h3 class="font-semibold">
                                <?= eDetail($notif['judul']) ?>
                            </h3>

                            <span class="text-xs rounded-full px-2 py-1 <?= (int) $notif['sudah_dibaca'] === 1
                                ? (
                                    $isLight
                                        ? 'bg-slate-200 text-slate-600'
                                        : 'bg-slate-700 text-slate-200'
                                )
                                : 'bg-blue-100 text-blue-700'
                            ?>">
                                <?= (int) $notif['sudah_dibaca'] === 1
                                    ? 'Sudah dibaca'
                                    : 'Baru'
                                ?>
                            </span>

                        </div>

                        <p class="text-sm leading-6 mt-2 break-words">
                            <?= eDetail($notif['pesan']) ?>
                        </p>

                        <div class="flex flex-wrap items-center gap-2 text-xs text-slate-400 mt-3">

                            <span>
                                Status:
                                <?= eDetail($notif['status_laporan']) ?>
                            </span>

                            <span>&middot;</span>

                            <span>
                                <?php
                                $waktuNotif = strtotime(
                                    $notif['dibuat_pada'] ?? ''
                                );
                                ?>

                                <?= $waktuNotif
                                    ? eDetail(date('d M Y, H:i', $waktuNotif))
                                    : '-'
                                ?>
                            </span>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

        <a
            href="index.php?page=notifikasi-pengguna&theme=<?= urlencode($theme) ?>"
            class="inline-flex items-center gap-2 mt-5 text-sm font-semibold text-blue-500 hover:text-blue-400"
        >
            <span class="material-symbols-outlined text-lg">
                notifications_active
            </span>

            Lihat semua notifikasi
        </a>

    </section>

</main>

</body>
</html>
