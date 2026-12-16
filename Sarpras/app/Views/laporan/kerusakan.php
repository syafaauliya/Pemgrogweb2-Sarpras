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
?>

<!DOCTYPE html>
<html lang="id" class="<?= $isLight ? 'light' : 'dark' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Kerusakan - AssetFlow</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
</head>

<body class="min-h-screen <?= $isLight ? 'bg-slate-50 text-slate-900' : 'bg-[#0b1020] text-white' ?>">

<?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="ml-64 min-h-screen">

    <?php require_once __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="p-8">

        <!-- HEADER -->
        <div class="mb-8">
            <p class="text-sm font-semibold text-blue-500 mb-1">Manajemen Laporan</p>
            <h1 class="text-3xl font-bold <?= $isLight ? 'text-slate-900' : 'text-white' ?>">Laporan Kerusakan</h1>
            <p class="mt-2 text-sm <?= $isLight ? 'text-slate-500' : 'text-slate-400' ?>">
                Kelola laporan kerusakan fasilitas yang dikirim oleh Guru dan Siswa.
            </p>
        </div>

        <!-- SUCCESS -->
        <?php if (isset($_GET['success']) && $_GET['success'] === 'update'): ?>
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined">check_circle</span>
                    <span class="font-medium">Status laporan berhasil diperbarui.</span>
                </div>
            </div>
        <?php endif; ?>

        <!-- ERROR -->
        <?php if (isset($_GET['error']) && $_GET['error'] === 'status'): ?>
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700">
                Status laporan tidak valid.
            </div>
        <?php endif; ?>

        <!-- CARD -->
        <div class="rounded-2xl border overflow-hidden <?= $isLight ? 'bg-white border-slate-200 shadow-sm' : 'bg-[#161b2a] border-white/10' ?>">

            <!-- CARD HEADER -->
            <div class="px-6 py-5 border-b <?= $isLight ? 'border-slate-200' : 'border-white/10' ?>">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <span class="material-symbols-outlined">report_problem</span>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg">Daftar Laporan</h2>
                        <p class="text-sm <?= $isLight ? 'text-slate-500' : 'text-slate-400' ?>">Laporan kerusakan dari pengguna sistem.</p>
                    </div>
                </div>
            </div>

            <!-- EMPTY -->
            <?php if (empty($laporan)): ?>
                <div class="p-12 text-center">
                    <span class="material-symbols-outlined text-6xl text-slate-300">assignment</span>
                    <h3 class="font-semibold mt-4">Belum ada laporan</h3>
                    <p class="text-sm text-slate-400 mt-1">Belum ada laporan kerusakan yang dikirim pengguna.</p>
                </div>
            <?php else: ?>

                <!-- TABLE -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="<?= $isLight ? 'bg-slate-50' : 'bg-white/5' ?>">
                            <tr>
                                <th class="text-left px-6 py-4 font-semibold">Laporan</th>
                                <th class="text-left px-6 py-4 font-semibold">Pelapor</th>
                                <th class="text-left px-6 py-4 font-semibold">Lokasi</th>
                                <th class="text-left px-6 py-4 font-semibold">Status</th>
                                <th class="text-left px-6 py-4 font-semibold">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y <?= $isLight ? 'divide-slate-100' : 'divide-white/5' ?>">
                            <?php foreach ($laporan as $row): ?>
                                <?php
                                $status = $row['status'];
                                $statusClass = match ($status) {
                                    'menunggu' => 'bg-amber-50 text-amber-700',
                                    'diverifikasi' => 'bg-purple-50 text-purple-700',
                                    'diproses' => 'bg-blue-50 text-blue-700',
                                    'selesai' => 'bg-emerald-50 text-emerald-700',
                                    'ditolak' => 'bg-red-50 text-red-700',
                                    default => 'bg-slate-100 text-slate-600'
                                };
                                $statusLabel = match ($status) {
                                    'menunggu' => 'Menunggu',
                                    'diverifikasi' => 'Diverifikasi',
                                    'diproses' => 'Diproses',
                                    'selesai' => 'Selesai',
                                    'ditolak' => 'Ditolak',
                                    default => ucfirst($status)
                                };
                                ?>
                                <tr class="<?= $isLight ? 'hover:bg-slate-50' : 'hover:bg-white/5' ?> transition">
                                    <!-- LAPORAN -->
                                    <td class="px-6 py-5">
                                        <div class="font-semibold <?= $isLight ? 'text-slate-900' : 'text-white' ?>">
                                            <?= htmlspecialchars($row['judul']) ?>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            <?= htmlspecialchars($row['jenis_kerusakan']) ?>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            <?= date('d M Y H:i', strtotime($row['tanggal_laporan'])) ?>
                                        </div>
                                    </td>

                                    <!-- PELAPOR -->
                                    <td class="px-6 py-5">
                                        <div class="font-medium">
                                            <?= htmlspecialchars($row['nama_pelapor']) ?>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            <?= htmlspecialchars($row['role']) ?> · <?= htmlspecialchars($row['jabatan']) ?>
                                        </div>
                                    </td>

                                    <!-- LOKASI -->
                                    <td class="px-6 py-5">
                                        <div class="font-medium">
                                            <?= htmlspecialchars($row['nama_ruang']) ?>
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            <?= htmlspecialchars($row['kode_lokasi']) ?>
                                        </div>
                                        <?php if (!empty($row['nama_aset'])): ?>
                                            <div class="text-xs text-blue-500 mt-2">
                                                <?= htmlspecialchars($row['nama_aset']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>

                                    <!-- STATUS -->
                                    <td class="px-6 py-5">
                                        <span class="inline-flex px-3 py-1.5 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                            <?= $statusLabel ?>
                                        </span>
                                    </td>

                                    <!-- AKSI -->
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-2">
                                            <a href="?page=detail-laporan-kerusakan&id=<?= (int) $row['id'] ?>&theme=<?= urlencode($theme) ?>" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold hover:bg-slate-200 transition">
                                                <span class="material-symbols-outlined text-[18px]">visibility</span>
                                                Detail
                                            </a>
                                            <button type="button" onclick="openModal(<?= (int) $row['id'] ?>)" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition">
                                                <span class="material-symbols-outlined text-[18px]">edit</span>
                                                Kelola
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- ===================================================== -->
    <!-- MODAL UPDATE STATUS -->
    <!-- ===================================================== -->
    <?php if (!empty($laporan)): ?>
        <?php foreach ($laporan as $row): ?>
            <div id="modal-<?= (int) $row['id'] ?>" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4">
                <div class="w-full max-w-lg rounded-2xl p-6 shadow-2xl <?= $isLight ? 'bg-white' : 'bg-[#161b2a] border border-white/10' ?>">
                    
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="text-lg font-bold">Kelola Laporan</h2>
                            <p class="text-sm text-slate-400 mt-1"><?= htmlspecialchars($row['judul']) ?></p>
                        </div>
                        <button type="button" onclick="closeModal(<?= (int) $row['id'] ?>)" class="w-9 h-9 rounded-lg hover:bg-slate-100 dark:hover:bg-white/5 flex items-center justify-center">
                            <span class="material-symbols-outlined">close</span>
                        </button>
                    </div>

                    <!-- DETAIL -->
                    <div class="p-4 rounded-xl mb-5 <?= $isLight ? 'bg-slate-50' : 'bg-white/5' ?>">
                        <p class="text-xs text-slate-400 mb-1">Deskripsi Kerusakan</p>
                        <p class="text-sm leading-6"><?= nl2br(htmlspecialchars($row['deskripsi'])) ?></p>
                    </div>

                    <form action="?page=update-laporan-kerusakan" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <input type="hidden" name="theme" value="<?= htmlspecialchars($theme) ?>">

                        <div class="mb-5">
                            <label class="block text-sm font-semibold mb-2">Status Laporan</label>
                            <select name="status" required class="w-full px-4 py-3 rounded-xl border outline-none <?= $isLight ? 'bg-white border-slate-200 text-slate-800' : 'bg-[#0f1424] border-white/10 text-white' ?>">
                                <option value="menunggu" <?= $row['status'] === 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                                <option value="diverifikasi" <?= $row['status'] === 'diverifikasi' ? 'selected' : '' ?>>Diverifikasi</option>
                                <option value="diproses" <?= $row['status'] === 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                <option value="selesai" <?= $row['status'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                <option value="ditolak" <?= $row['status'] === 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-semibold mb-2">Catatan Admin</label>
                            <textarea name="catatan_admin" rows="4" placeholder="Tambahkan catatan untuk pelapor..." class="w-full px-4 py-3 rounded-xl border outline-none resize-none <?= $isLight ? 'bg-white border-slate-200 text-slate-800' : 'bg-[#0f1424] border-white/10 text-white' ?>"><?= htmlspecialchars($row['catatan_admin'] ?? '') ?></textarea>
                        </div>

                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="closeModal(<?= (int) $row['id'] ?>)" class="px-5 py-2.5 rounded-xl border font-semibold text-sm <?= $isLight ? 'border-slate-200 text-slate-600 hover:bg-slate-50' : 'border-white/10 text-slate-300 hover:bg-white/5' ?>">Batal</button>
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</main>

<script>
function openModal(id) {
    const modal = document.getElementById('modal-' + id);
    if (!modal) {
        return;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModal(id) {
    const modal = document.getElementById('modal-' + id);
    if (!modal) {
        return;
    }
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('click', function(event) {
    if (event.target.classList.contains('bg-black/50')) {
        event.target.classList.add('hidden');
        event.target.classList.remove('flex');
    }
});
</script>

</body>
</html>