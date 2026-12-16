
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Pastikan pengguna sudah login.
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true ||
    !in_array($_SESSION['role'] ?? '', ['guru', 'siswa'], true)
) {
    header('Location: index.html');
    exit;
}

require_once __DIR__ . '/../../Models/Notifikasi.php';
require_once __DIR__ . '/../../../config/database.php';

$userId = (int) ($_SESSION['user_id'] ?? 0);

if ($userId <= 0) {
    header('Location: index.html');
    exit;
}

$theme = ($_REQUEST['theme'] ?? 'dark') === 'light'
    ? 'light'
    : 'dark';

$isLight = $theme === 'light';
$pesanAksi = '';
$errorAksi = '';

/*
|--------------------------------------------------------------------------
| Tandai notifikasi sudah dibaca
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $idNotifikasi = (int) ($_POST['id'] ?? 0);

    if ($idNotifikasi <= 0) {

        $errorAksi = 'ID notifikasi tidak valid.';

    } else {

        $db = Database::getConnection();

        if (!$db) {

            $errorAksi = 'Koneksi database gagal.';

        } else {

            // Pastikan notifikasi memang milik pengguna yang login.
            $stmt = $db->prepare("
                UPDATE notifikasi
                SET sudah_dibaca = 1
                WHERE id = ?
                  AND user_id = ?
                  AND sudah_dibaca = 0
            ");

            if (!$stmt) {

                $errorAksi = 'Gagal menyiapkan query: ' . $db->error;

            } else {

                $stmt->bind_param(
                    'ii',
                    $idNotifikasi,
                    $userId
                );

                if (!$stmt->execute()) {

                    $errorAksi = 'Gagal memperbarui notifikasi: '
                        . $stmt->error;

                } elseif ($stmt->affected_rows > 0) {

                    $pesanAksi = 'Notifikasi berhasil ditandai sudah dibaca.';

                } else {

                    // Periksa apakah notifikasi sudah dibaca
                    // atau tidak ditemukan untuk pengguna ini.
                    $stmtCek = $db->prepare("
                        SELECT sudah_dibaca
                        FROM notifikasi
                        WHERE id = ?
                          AND user_id = ?
                        LIMIT 1
                    ");

                    if (!$stmtCek) {

                        $errorAksi = 'Gagal memeriksa notifikasi: '
                            . $db->error;

                    } else {

                        $stmtCek->bind_param(
                            'ii',
                            $idNotifikasi,
                            $userId
                        );

                        $stmtCek->execute();

                        $dataCek = $stmtCek
                            ->get_result()
                            ->fetch_assoc();

                        $stmtCek->close();

                        if (!$dataCek) {
                            $errorAksi =
                                'Notifikasi tidak ditemukan untuk akun ini.';
                        } else {
                            $pesanAksi =
                                'Notifikasi sudah dibaca sebelumnya.';
                        }
                    }
                }

                $stmt->close();
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Ambil data notifikasi terbaru
|--------------------------------------------------------------------------
*/

$notifikasiSaya = Notifikasi::untukPengguna($userId, 50);
$totalBelumDibaca = Notifikasi::jumlahBelumDibaca($userId);

function escapeNotifikasi($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notifikasi - AssetFlow</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined"
        rel="stylesheet"
    >
</head>

<body class="<?= $isLight
    ? 'bg-slate-50 text-slate-900'
    : 'bg-[#0b1020] text-white'
?> min-h-screen p-6 md:p-10">

<div class="max-w-4xl mx-auto">

    <a
        href="index.php?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>"
        class="text-blue-500 hover:underline text-sm"
    >
        ← Kembali ke Dashboard
    </a>

    <div class="flex flex-wrap items-center justify-between gap-4 mt-6 mb-8">

        <div>
            <h1 class="text-3xl font-bold">
                Notifikasi Saya
            </h1>

            <p class="text-sm text-slate-400 mt-2">
                Informasi terbaru mengenai laporan kerusakan Anda.
            </p>
        </div>

        <div class="rounded-xl px-4 py-3 border
            <?= $isLight
                ? 'bg-white border-slate-200'
                : 'bg-[#161b2a] border-white/10'
            ?>">

            <span class="text-sm text-slate-400">
                Belum dibaca
            </span>

            <p class="text-2xl font-bold text-blue-500">
                <?= (int) $totalBelumDibaca ?>
            </p>
        </div>

    </div>

    <?php if ($pesanAksi !== ''): ?>
        <div class="mb-5 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-500">
            <?= escapeNotifikasi($pesanAksi) ?>
        </div>
    <?php endif; ?>

    <?php if ($errorAksi !== ''): ?>
        <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-500">
            <?= escapeNotifikasi($errorAksi) ?>
        </div>
    <?php endif; ?>

    <div class="rounded-2xl border overflow-hidden
        <?= $isLight
            ? 'bg-white border-slate-200'
            : 'bg-[#161b2a] border-white/10'
        ?>">

        <?php if (empty($notifikasiSaya)): ?>

            <div class="p-12 text-center">

                <span class="material-symbols-outlined text-5xl text-slate-400">
                    notifications_off
                </span>

                <h2 class="font-semibold mt-3">
                    Belum ada notifikasi
                </h2>

                <p class="text-sm text-slate-400 mt-2">
                    Pemberitahuan perubahan status laporan akan muncul di sini.
                </p>

            </div>

        <?php else: ?>

            <?php foreach ($notifikasiSaya as $notif): ?>

                <?php
                $belumDibaca = (int) $notif['sudah_dibaca'] === 0;
                ?>

                <div class="p-5 border-b
                    <?= $isLight
                        ? 'border-slate-100'
                        : 'border-white/10'
                    ?>
                    <?= $belumDibaca
                        ? ($isLight ? 'bg-blue-50/70' : 'bg-blue-500/10')
                        : ''
                    ?>">

                    <div class="flex items-start gap-4">

                        <div class="w-11 h-11 shrink-0 rounded-xl flex items-center justify-center
                            <?= $belumDibaca
                                ? 'bg-blue-500/15 text-blue-500'
                                : 'bg-slate-500/10 text-slate-400'
                            ?>">

                            <span class="material-symbols-outlined">
                                notifications
                            </span>

                        </div>

                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h2 class="font-semibold">
                                    <?= escapeNotifikasi($notif['judul']) ?>
                                </h2>

                                <?php if ($belumDibaca): ?>

                                    <span class="text-xs text-blue-500 font-semibold">
                                        Baru
                                    </span>

                                <?php else: ?>

                                    <span class="text-xs text-green-500">
                                        Sudah dibaca
                                    </span>

                                <?php endif; ?>

                            </div>

                            <p class="text-sm text-slate-400 mt-2">
                                <?= escapeNotifikasi($notif['pesan']) ?>
                            </p>

                            <p class="text-xs text-slate-500 mt-2">
                                <?php
                                echo !empty($notif['dibuat_pada'])
                                    ? date(
                                        'd M Y, H:i',
                                        strtotime($notif['dibuat_pada'])
                                    )
                                    : '-';
                                ?>
                            </p>

                            <div class="flex flex-wrap items-center gap-4 mt-4">

                                <a
                                    href="index.php?page=detail-laporan-pengguna&id=<?= (int) $notif['laporan_id'] ?>&theme=<?= urlencode($theme) ?>"
                                    class="text-sm text-blue-500 font-semibold hover:underline"
                                >
                                    Lihat Detail Laporan →
                                </a>

                                <?php if ($belumDibaca): ?>

                                    <form
                                        method="POST"
                                        action="index.php?page=notifikasi-pengguna&theme=<?= urlencode($theme) ?>"
                                    >

                                        <input
                                            type="hidden"
                                            name="id"
                                            value="<?= (int) $notif['id'] ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="theme"
                                            value="<?= escapeNotifikasi($theme) ?>"
                                        >

                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 px-3 py-2 text-sm font-semibold text-white transition"
                                        >

                                            <span class="material-symbols-outlined text-base">
                                                mark_email_read
                                            </span>

                                            Tandai sudah dibaca

                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
