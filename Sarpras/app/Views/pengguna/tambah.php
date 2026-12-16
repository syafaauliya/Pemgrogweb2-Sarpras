<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

$namaUser = $_SESSION['nama']
    ?? $_SESSION['username']
    ?? 'Admin';

$error = $error ?? '';

?>

<!DOCTYPE html>
<html lang="id" class="<?= $isLight ? 'light' : 'dark' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna - AssetFlow</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,300..700,0..1,-50..200"
        rel="stylesheet"
    >

    <script>
        tailwind.config = {
            darkMode: 'class'
        };
    </script>
</head>

<body class="<?= $isLight
    ? 'bg-slate-50 text-slate-800'
    : 'bg-slate-950 text-white'
?>">

<div class="min-h-screen">

    <!-- SIDEBAR -->
    <?php
    $currentPage = 'pengguna';
    require_once __DIR__ . '/../layouts/sidebar.php';
    ?>

    <!-- MAIN -->
    <main class="ml-64 min-h-screen">

        <!-- TOPBAR -->
        <header class="<?= $isLight
            ? 'bg-white border-slate-200'
            : 'bg-slate-900 border-slate-800'
        ?> border-b h-20 flex items-center justify-between px-8">

            <div class="flex items-center gap-4">

                <a
                    href="?page=pengguna&theme=<?= urlencode($theme) ?>"
                    class="<?= $isLight
                        ? 'text-slate-500 hover:text-indigo-600'
                        : 'text-slate-400 hover:text-white'
                    ?> flex items-center gap-2 transition"
                >
                    <span class="material-symbols-outlined">
                        arrow_back
                    </span>

                    <span class="text-sm font-medium">
                        Kembali
                    </span>
                </a>

            </div>

            <div class="flex items-center gap-4">

                <!-- THEME -->
                <a
                    href="?page=tambah-pengguna&theme=<?= $isLight ? 'dark' : 'light' ?>"
                    class="<?= $isLight
                        ? 'bg-white border-slate-200 text-slate-600'
                        : 'bg-slate-800 border-slate-700 text-slate-300'
                    ?> border rounded-xl px-4 py-2 flex items-center gap-2 text-sm font-medium"
                >

                    <span class="material-symbols-outlined text-[20px]">
                        <?= $isLight ? 'dark_mode' : 'light_mode' ?>
                    </span>

                    Mode:
                    <?= $isLight ? 'Light' : 'Dark' ?>

                </a>

                <!-- USER -->
                <div class="border-l pl-5
                    <?= $isLight
                        ? 'border-slate-200'
                        : 'border-slate-700'
                    ?>
                ">

                    <p class="text-sm font-semibold">
                        <?= htmlspecialchars($namaUser) ?>
                    </p>

                    <p class="text-xs
                        <?= $isLight
                            ? 'text-slate-400'
                            : 'text-slate-500'
                        ?>
                    ">
                        Administrator
                    </p>

                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <section class="p-8 max-w-5xl">

            <!-- BREADCRUMB -->
            <div class="flex items-center gap-2 text-sm mb-3">

                <a
                    href="?page=dashboard&theme=<?= urlencode($theme) ?>"
                    class="text-blue-600 hover:text-blue-700"
                >
                    Dashboard
                </a>

                <span class="text-slate-400">›</span>

                <a
                    href="?page=pengguna&theme=<?= urlencode($theme) ?>"
                    class="text-blue-600 hover:text-blue-700"
                >
                    Manajemen Pengguna
                </a>

                <span class="text-slate-400">›</span>

                <span class="<?= $isLight
                    ? 'text-slate-500'
                    : 'text-slate-400'
                ?>">
                    Tambah Pengguna
                </span>

            </div>


            <!-- TITLE -->
            <div class="mb-8">

                <h1 class="text-3xl font-bold mb-2">
                    Tambah Pengguna
                </h1>

                <p class="<?= $isLight
                    ? 'text-slate-500'
                    : 'text-slate-400'
                ?>">
                    Tambahkan akun Guru atau Siswa ke dalam sistem AssetFlow.
                </p>

            </div>


            <!-- ERROR -->
            <?php if ($error !== ''): ?>

                <div class="mb-6 p-4 rounded-xl
                    <?= $isLight
                        ? 'bg-red-50 border border-red-200 text-red-700'
                        : 'bg-red-950/40 border border-red-800 text-red-300'
                    ?>
                ">

                    <div class="flex items-start gap-3">

                        <span class="material-symbols-outlined">
                            error
                        </span>

                        <div>
                            <p class="font-semibold">
                                Gagal menambahkan pengguna
                            </p>

                            <p class="text-sm mt-1">
                                <?= htmlspecialchars($error) ?>
                            </p>
                        </div>

                    </div>

                </div>

            <?php endif; ?>


            <!-- FORM CARD -->
            <div class="<?= $isLight
                ? 'bg-white border-slate-200'
                : 'bg-slate-900 border-slate-800'
            ?> border rounded-2xl shadow-sm overflow-hidden">

                <!-- CARD HEADER -->
                <div class="px-6 py-5 border-b
                    <?= $isLight
                        ? 'border-slate-200'
                        : 'border-slate-800'
                    ?>
                ">

                    <div class="flex items-center gap-3">

                        <div class="w-11 h-11 rounded-xl
                            <?= $isLight
                                ? 'bg-blue-50 text-blue-600'
                                : 'bg-blue-500/10 text-blue-400'
                            ?>
                            flex items-center justify-center
                        ">

                            <span class="material-symbols-outlined">
                                person_add
                            </span>

                        </div>

                        <div>

                            <h2 class="font-semibold text-lg">
                                Informasi Pengguna
                            </h2>

                            <p class="text-sm
                                <?= $isLight
                                    ? 'text-slate-400'
                                    : 'text-slate-500'
                                ?>
                            ">
                                Isi data akun pengguna dengan lengkap.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- FORM -->
                <form
                    action="?page=tambah-pengguna&theme=<?= urlencode($theme) ?>"
                    method="POST"
                    class="p-6"
                >

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">


                        <!-- NAMA -->
                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Nama Lengkap
                            </label>

                            <input
                                type="text"
                                name="nama"
                                value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                                placeholder="Contoh: Budi Santoso"
                                required
                                class="w-full px-4 py-3 rounded-xl border outline-none transition
                                <?= $isLight
                                    ? 'bg-white border-slate-200 focus:border-blue-500 text-slate-800'
                                    : 'bg-slate-800 border-slate-700 focus:border-blue-500 text-white'
                                ?>"
                            >

                        </div>


                        <!-- USERNAME -->
                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                                placeholder="Contoh: budi.santoso"
                                required
                                class="w-full px-4 py-3 rounded-xl border outline-none transition
                                <?= $isLight
                                    ? 'bg-white border-slate-200 focus:border-blue-500 text-slate-800'
                                    : 'bg-slate-800 border-slate-700 focus:border-blue-500 text-white'
                                ?>"
                            >

                            <p class="text-xs mt-2
                                <?= $isLight
                                    ? 'text-slate-400'
                                    : 'text-slate-500'
                                ?>
                            ">
                                Username digunakan untuk login.
                            </p>

                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                placeholder="Minimal 6 karakter"
                                minlength="6"
                                required
                                class="w-full px-4 py-3 rounded-xl border outline-none transition
                                <?= $isLight
                                    ? 'bg-white border-slate-200 focus:border-blue-500 text-slate-800'
                                    : 'bg-slate-800 border-slate-700 focus:border-blue-500 text-white'
                                ?>"
                            >

                            <p class="text-xs mt-2
                                <?= $isLight
                                    ? 'text-slate-400'
                                    : 'text-slate-500'
                                ?>
                            ">
                                Password akan disimpan secara aman.
                            </p>

                        </div>


                        <!-- JABATAN -->
                        <div>

                            <label class="block text-sm font-semibold mb-2">
                                Jabatan
                            </label>

                            <input
                                type="text"
                                name="jabatan"
                                value="<?= htmlspecialchars($_POST['jabatan'] ?? '') ?>"
                                placeholder="Contoh: Guru Matematika"
                                required
                                class="w-full px-4 py-3 rounded-xl border outline-none transition
                                <?= $isLight
                                    ? 'bg-white border-slate-200 focus:border-blue-500 text-slate-800'
                                    : 'bg-slate-800 border-slate-700 focus:border-blue-500 text-white'
                                ?>"
                            >

                        </div>


                        <!-- ROLE -->
                        <div class="md:col-span-2">

                            <label class="block text-sm font-semibold mb-2">
                                Role Pengguna
                            </label>

                            <select
                                name="role"
                                required
                                class="w-full px-4 py-3 rounded-xl border outline-none transition
                                <?= $isLight
                                    ? 'bg-white border-slate-200 focus:border-blue-500 text-slate-800'
                                    : 'bg-slate-800 border-slate-700 focus:border-blue-500 text-white'
                                ?>"
                            >

                                <option value="">
                                    Pilih Role
                                </option>

                                <option
                                    value="guru"
                                    <?= (($_POST['role'] ?? '') === 'guru')
                                        ? 'selected'
                                        : ''
                                    ?>
                                >
                                    Guru
                                </option>

                                <option
                                    value="siswa"
                                    <?= (($_POST['role'] ?? '') === 'siswa')
                                        ? 'selected'
                                        : ''
                                    ?>
                                >
                                    Siswa
                                </option>

                            </select>

                            <p class="text-xs mt-2
                                <?= $isLight
                                    ? 'text-slate-400'
                                    : 'text-slate-500'
                                ?>
                            ">
                                Admin tidak dapat dibuat melalui halaman ini.
                            </p>

                        </div>

                    </div>


                    <!-- BUTTON -->
                    <div class="flex justify-end gap-3 mt-8 pt-6 border-t
                        <?= $isLight
                            ? 'border-slate-200'
                            : 'border-slate-800'
                        ?>
                    ">

                        <a
                            href="?page=pengguna&theme=<?= urlencode($theme) ?>"
                            class="<?= $isLight
                                ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                                : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                            ?>
                            px-5 py-3 rounded-xl font-semibold transition
                            "
                        >
                            Batal
                        </a>

                        <button
                            type="submit"
                            class="px-5 py-3 rounded-xl
                            bg-gradient-to-r from-blue-600 to-indigo-600
                            hover:from-blue-700 hover:to-indigo-700
                            text-white font-semibold shadow-md
                            flex items-center gap-2 transition"
                        >

                            <span class="material-symbols-outlined text-[20px]">
                                person_add
                            </span>

                            Simpan Pengguna

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

</div>

</body>
</html>