<?php
$currentPage = $currentPage ?? 'dashboard';
$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');


/*
|--------------------------------------------------------------------------
| STATUS DATABASE
|--------------------------------------------------------------------------
*/

$dbStatus = false;
$dbName = 'sarpras';
$totalAset = 0;

try {

    require_once __DIR__ . '/../../../config/database.php';

    $db = Database::getConnection();

    if ($db && !$db->connect_error) {

        $dbStatus = true;

        /*
        | Ambil nama database yang sedang digunakan
        */
        $resultDb = $db->query("SELECT DATABASE() AS nama_database");

        if ($resultDb && $rowDb = $resultDb->fetch_assoc()) {

            if (!empty($rowDb['nama_database'])) {
                $dbName = $rowDb['nama_database'];
            }

        }


        /*
        | Ambil jumlah data aset sebenarnya
        */
        $resultAset = $db->query("
            SELECT COUNT(*) AS total
            FROM aset
        ");

        if ($resultAset && $rowAset = $resultAset->fetch_assoc()) {

            $totalAset = (int) $rowAset['total'];

        }

    }

} catch (Exception $e) {

    $dbStatus = false;

}
?>


<!-- Sidebar Navigation -->
<aside
    class="fixed left-0 top-0 h-screen w-64 z-50 flex flex-col
    <?= $isLight
        ? 'bg-white/85 border-r border-slate-200/80 shadow-[4px_0_24px_rgba(15,23,42,0.04)]'
        : 'bg-[#161b2a]/85 border-r border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
    ?>
    backdrop-blur-2xl"
>


    <!-- Logo -->
    <div class="p-6 flex flex-col gap-2">

        <a
            href="?page=dashboard&theme=<?= $theme ?>"
            class="flex items-center gap-3"
        >

            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-lg shadow-blue-500/30"
            >
                <span class="material-symbols-outlined text-[22px]">
                    corporate_fare
                </span>
            </div>

            <div class="flex flex-col">

                <span
                    class="font-display font-bold text-lg
                    <?= $isLight ? 'text-slate-900' : 'text-white' ?>
                    tracking-tight leading-none"
                >
                    AssetFlow
                </span>

                <span
                    class="font-mono text-[10px] text-blue-500 font-bold uppercase tracking-widest mt-1"
                >
                    SIM Sarpras
                </span>

            </div>

        </a>


        <!-- Nama Sekolah -->
        <div
            class="mt-2 px-3 py-1.5 rounded-lg
            <?= $isLight
                ? 'bg-slate-100/90 border border-slate-200/60'
                : 'bg-white/5 border border-white/10'
            ?>"
        >

            <p
                class="text-xs font-semibold
                <?= $isLight ? 'text-slate-700' : 'text-slate-200' ?>
                truncate"
            >
                SMK Setia Gama
            </p>

            <p
                class="text-[10px]
                <?= $isLight ? 'text-slate-400' : 'text-slate-400' ?>
                truncate"
            >
                Academic Asset Portal
            </p>

        </div>

    </div>


    <!-- Navigation -->
    <nav class="flex-1 px-4 py-2 flex flex-col gap-1.5 overflow-y-auto">


        <!-- Dashboard -->
        <a
            href="?page=dashboard&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'dashboard'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                dashboard
            </span>

            <span>Dashboard</span>

        </a>


        <!-- Data Aset -->
        <a
            href="?page=data-aset&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'data-aset'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                inventory_2
            </span>

            <span>Data Aset</span>

        </a>


        <!-- Tambah Aset -->
        <a
            href="?page=tambah-aset&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'tambah-aset'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                add_circle
            </span>

            <span>Tambah Aset</span>

        </a>


        <!-- Kategori -->
        <a
            href="?page=kategori&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'kategori'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                category
            </span>

            <span>Kategori</span>

        </a>


        <!-- Lokasi -->
        <a
            href="?page=lokasi&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'lokasi'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                location_on
            </span>

            <span>Lokasi & Ruang</span>

        </a>


        <!-- Pengguna -->
        <a
            href="?page=pengguna&theme=<?= urlencode($theme) ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'pengguna'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >
            <span class="material-symbols-outlined text-[20px]">
                group
            </span>

            <span>Pengguna</span>
        </a>

        <!-- Laporan -->
        <a
            href="?page=laporan&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'laporan'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                summarize
            </span>

            <span>Laporan Aset</span>

        </a>


        <!-- Laporan Kerusakan -->
        <a
            href="?page=laporan-kerusakan&theme=<?= urlencode($theme) ?>"
            class="
                flex items-center gap-3
                px-3.5 py-2.5
                rounded-xl
                text-sm
                font-medium
                transition-all

                <?= $currentPage === 'laporan-kerusakan'
                    ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                    : ($isLight
                        ? 'text-slate-600 hover:bg-slate-100'
                        : 'text-slate-400 hover:bg-white/5 hover:text-white'
                    )
                ?>
            "
        >

            <span class="material-symbols-outlined text-[20px]">
                report_problem
            </span>

            <span>
                Laporan Kerusakan
            </span>

        </a>

        <!-- Pengaturan -->
        <a
            href="?page=pengaturan&theme=<?= $theme ?>"
            class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all
            <?= $currentPage === 'pengaturan'
                ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-md shadow-blue-500/25 font-semibold'
                : ($isLight
                    ? 'text-slate-600 hover:bg-slate-100'
                    : 'text-slate-400 hover:bg-white/5 hover:text-white'
                )
            ?>"
        >

            <span class="material-symbols-outlined text-[20px]">
                settings
            </span>

            <span>Pengaturan</span>

        </a>

    </nav>


    <!-- ====================================================== -->
    <!-- DATABASE SYNC STATUS -->
    <!-- ====================================================== -->

    <div class="p-4 flex flex-col gap-3">

        <div
            class="p-3 rounded-xl
            <?= $isLight
                ? 'bg-slate-100/90 border border-slate-200/70'
                : 'bg-white/5 border border-white/10'
            ?>"
        >

            <!-- Judul + Status -->
            <div class="flex items-center justify-between mb-1.5">

                <span
                    class="text-[11px]
                    <?= $isLight ? 'text-slate-500' : 'text-slate-400' ?>
                    font-medium"
                >
                    Sync MySQL DB
                </span>


                <?php if ($dbStatus): ?>

                    <!-- DATABASE AKTIF -->
                    <span
                        class="flex items-center gap-1 text-[11px] text-emerald-500 font-semibold"
                    >

                        <span
                            class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"
                        ></span>

                        Aktif

                    </span>

                <?php else: ?>

                    <!-- DATABASE TERPUTUS -->
                    <span
                        class="flex items-center gap-1 text-[11px] text-rose-500 font-semibold"
                    >

                        <span
                            class="w-1.5 h-1.5 rounded-full bg-rose-500"
                        ></span>

                        Terputus

                    </span>

                <?php endif; ?>

            </div>


            <!-- Progress Bar -->
            <div
                class="w-full
                <?= $isLight ? 'bg-slate-200' : 'bg-slate-800' ?>
                h-1.5 rounded-full overflow-hidden mb-1"
            >

                <div
                    class="h-full rounded-full transition-all duration-500
                    <?= $dbStatus
                        ? 'bg-emerald-500 w-full'
                        : 'bg-rose-500 w-[25%]'
                    ?>"
                ></div>

            </div>


            <!-- Database Info -->
            <div
                class="flex justify-between items-center text-[10px]
                <?= $isLight ? 'text-slate-400' : 'text-slate-500' ?>"
            >

                <span>
                    <?= htmlspecialchars($dbName) ?>
                </span>


                <?php if ($dbStatus): ?>

                    <span class="text-blue-500 font-semibold">
                        <?= number_format($totalAset) ?> Data Aset
                    </span>

                <?php else: ?>

                    <span class="text-rose-500 font-semibold">
                        Tidak terhubung
                    </span>

                <?php endif; ?>

            </div>

        </div>


        <!-- Logout -->
                <a
            href="logout.php"
            class="..."
        >
            <span class="material-symbols-outlined">
                logout
            </span>

            <span>Keluar Sistem</span>
        </a>

    </div>

</aside>