<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

$namaUser = $_SESSION['nama'] ?? $_SESSION['username'] ?? 'Admin';

function roleLabel($role)
{
    return match ($role) {
        'admin' => 'Admin',
        'guru'  => 'Guru',
        'siswa' => 'Siswa',
        default => ucfirst($role)
    };
}

function roleClass($role, $isLight)
{
    return match ($role) {
        'admin' => $isLight
            ? 'bg-indigo-50 text-indigo-700'
            : 'bg-indigo-500/15 text-indigo-300',

        'guru' => $isLight
            ? 'bg-blue-50 text-blue-700'
            : 'bg-blue-500/15 text-blue-300',

        'siswa' => $isLight
            ? 'bg-emerald-50 text-emerald-700'
            : 'bg-emerald-500/15 text-emerald-300',

        default => $isLight
            ? 'bg-slate-100 text-slate-600'
            : 'bg-white/10 text-slate-300'
    };
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Manajemen Pengguna - AssetFlow
    </title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet"
    >

</head>

<body
    class="
        min-h-screen
        font-['Inter']
        <?= $isLight
            ? 'bg-gradient-to-br from-slate-50 via-white to-blue-50 text-slate-800'
            : 'bg-[#0a0f1d] text-slate-100'
        ?>
    "
>

    <?php
    /*
    |--------------------------------------------------------------------------
    | SIDEBAR
    |--------------------------------------------------------------------------
    */

    $currentPage = 'pengguna';

    require_once
        __DIR__ . '/../layouts/sidebar.php';
    ?>


    <!-- ================================================= -->
    <!-- TOPBAR -->
    <!-- ================================================= -->

    <header
        class="
            fixed
            top-0
            left-64
            right-0
            z-40
            h-16
            px-6
            flex
            items-center
            justify-between
            border-b
            backdrop-blur-xl
            <?= $isLight
                ? 'bg-white/80 border-slate-200'
                : 'bg-[#111827]/80 border-white/10'
            ?>
        "
    >

        <!-- Search -->

        <div
            class="
                w-full
                max-w-md
                flex
                items-center
                gap-3
                px-4
                py-2
                rounded-xl
                border
                <?= $isLight
                    ? 'bg-slate-50 border-slate-200'
                    : 'bg-white/5 border-white/10'
                ?>
            "
        >

            <span
                class="
                    material-symbols-outlined
                    text-[20px]
                    <?= $isLight
                        ? 'text-slate-400'
                        : 'text-slate-500'
                    ?>
                "
            >
                search
            </span>

            <span
                class="
                    text-sm
                    <?= $isLight
                        ? 'text-slate-400'
                        : 'text-slate-500'
                    ?>
                "
            >
                Cari pengguna...
            </span>

        </div>


        <!-- Right -->

        <div class="flex items-center gap-4 ml-6">

            <!-- Theme -->

            <a
                href="?page=pengguna&theme=<?= $isLight ? 'dark' : 'light' ?>"
                class="
                    flex
                    items-center
                    gap-2
                    px-4
                    py-2
                    rounded-xl
                    border
                    text-sm
                    font-medium
                    transition
                    whitespace-nowrap
                    <?= $isLight
                        ? 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'
                        : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'
                    ?>
                "
            >

                <span class="material-symbols-outlined text-[18px]">
                    <?= $isLight ? 'dark_mode' : 'light_mode' ?>
                </span>

                Mode:
                <?= $isLight ? 'Light' : 'Dark' ?>

            </a>


            <!-- Notification -->

            <button
                type="button"
                class="
                    w-10
                    h-10
                    rounded-xl
                    flex
                    items-center
                    justify-center
                    border
                    transition
                    <?= $isLight
                        ? 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'
                        : 'bg-white/5 border-white/10 text-slate-300 hover:bg-white/10'
                    ?>
                "
            >

                <span class="material-symbols-outlined text-[21px]">
                    notifications
                </span>

            </button>


            <!-- User -->

            <div
                class="
                    flex
                    items-center
                    gap-3
                    pl-3
                    border-l
                    <?= $isLight
                        ? 'border-slate-200'
                        : 'border-white/10'
                    ?>
                "
            >

                <div class="text-right">

                    <p
                        class="
                            text-sm
                            font-semibold
                            <?= $isLight
                                ? 'text-slate-800'
                                : 'text-white'
                            ?>
                        "
                    >
                        <?= htmlspecialchars($namaUser) ?>
                    </p>

                    <p class="text-xs text-slate-400">
                        Administrator
                    </p>

                </div>


                <div
                    class="
                        w-10
                        h-10
                        rounded-full
                        bg-blue-100
                        text-blue-700
                        flex
                        items-center
                        justify-center
                        font-bold
                    "
                >
                    <?= strtoupper(
                        substr($namaUser, 0, 1)
                    ) ?>
                </div>

            </div>

        </div>

    </header>


    <!-- ================================================= -->
    <!-- CONTENT -->
    <!-- ================================================= -->

    <main class="ml-64 pt-24 px-6 pb-10">

        <div class="max-w-7xl mx-auto">


            <!-- HEADER -->

            <div class="mb-8">

                <div class="flex items-start justify-between gap-5">

                    <div>

                        <p
                            class="
                                text-sm
                                font-semibold
                                text-blue-500
                                mb-1
                            "
                        >
                            Dashboard
                            <span class="mx-1 text-slate-300">›</span>
                            Manajemen Pengguna
                        </p>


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
                            Manajemen Pengguna
                        </h1>


                        <p class="text-slate-400 mt-2">

                            Kelola akun Guru dan Siswa
                            yang menggunakan sistem AssetFlow.

                        </p>

                    </div>


                    <!-- Tambah -->

                    <a
                        href="?page=tambah-pengguna&theme=<?= urlencode($theme) ?>"
                        class="
                            inline-flex
                            items-center
                            gap-2
                            px-5
                            py-3
                            rounded-xl
                            bg-gradient-to-r
                            from-blue-600
                            to-indigo-600
                            text-white
                            font-semibold
                            shadow-lg
                            shadow-blue-500/25
                            hover:from-blue-700
                            hover:to-indigo-700
                            transition
                            whitespace-nowrap
                        "
                    >

                        <span class="material-symbols-outlined text-[20px]">
                            person_add
                        </span>

                        Tambah Pengguna

                    </a>

                </div>

            </div>


            <!-- ================================================= -->
            <!-- INFO CARD -->
            <!-- ================================================= -->

            <div
                class="
                    mb-6
                    rounded-2xl
                    border
                    p-5
                    flex
                    items-center
                    gap-4
                    <?= $isLight
                        ? 'bg-white border-slate-200 shadow-sm'
                        : 'bg-[#161b2a] border-white/10'
                    ?>
                "
            >

                <div
                    class="
                        w-12
                        h-12
                        rounded-xl
                        flex
                        items-center
                        justify-center
                        <?= $isLight
                            ? 'bg-blue-50 text-blue-600'
                            : 'bg-blue-500/10 text-blue-400'
                        ?>
                    "
                >

                    <span class="material-symbols-outlined text-[26px]">
                        group
                    </span>

                </div>


                <div>

                    <h2 class="font-semibold">

                        Daftar Pengguna Sistem

                    </h2>

                    <p class="text-sm text-slate-400 mt-1">

                        Admin dapat mengelola akun Guru dan Siswa
                        yang terdaftar pada sistem.

                    </p>

                </div>

            </div>


            <!-- ================================================= -->
            <!-- TABLE -->
            <!-- ================================================= -->

            <div
                class="
                    rounded-2xl
                    border
                    overflow-hidden
                    <?= $isLight
                        ? 'bg-white border-slate-200 shadow-sm'
                        : 'bg-[#161b2a] border-white/10'
                    ?>
                "
            >

                <div
                    class="
                        px-6
                        py-5
                        border-b
                        <?= $isLight
                            ? 'border-slate-200'
                            : 'border-white/10'
                        ?>
                    "
                >

                    <h2 class="text-lg font-bold">
                        Data Pengguna
                    </h2>

                    <p class="text-sm text-slate-400 mt-1">
                        Daftar akun yang terdaftar pada sistem.
                    </p>

                </div>


                <div class="overflow-x-auto">

                    <table class="w-full">

                        <thead>

                            <tr
                                class="
                                    text-left
                                    text-xs
                                    uppercase
                                    tracking-wider
                                    <?= $isLight
                                        ? 'bg-slate-50 text-slate-500'
                                        : 'bg-white/5 text-slate-400'
                                    ?>
                                "
                            >

                                <th class="px-6 py-4">
                                    Pengguna
                                </th>

                                <th class="px-6 py-4">
                                    Username
                                </th>

                                <th class="px-6 py-4">
                                    Jabatan
                                </th>

                                <th class="px-6 py-4">
                                    Role
                                </th>

                                <th class="px-6 py-4">
                                    Terdaftar
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                <?= $isLight
                                    ? 'divide-slate-100'
                                    : 'divide-white/5'
                                ?>
                            "
                        >

                            <?php if (empty($pengguna)): ?>

                                <tr>

                                    <td
                                        colspan="5"
                                        class="
                                            px-6
                                            py-12
                                            text-center
                                            text-slate-400
                                        "
                                    >

                                        <span
                                            class="
                                                material-symbols-outlined
                                                text-5xl
                                                text-slate-300
                                            "
                                        >
                                            group_off
                                        </span>

                                        <p class="mt-3 font-semibold">
                                            Belum ada pengguna
                                        </p>

                                        <p class="text-sm mt-1">
                                            Silakan tambahkan pengguna baru.
                                        </p>

                                    </td>

                                </tr>

                            <?php else: ?>

                                <?php foreach ($pengguna as $user): ?>

                                    <tr
                                        class="
                                            transition
                                            <?= $isLight
                                                ? 'hover:bg-slate-50'
                                                : 'hover:bg-white/5'
                                            ?>
                                        "
                                    >

                                        <!-- Pengguna -->

                                        <td class="px-6 py-4">

                                            <div
                                                class="
                                                    flex
                                                    items-center
                                                    gap-3
                                                "
                                            >

                                                <div
                                                    class="
                                                        w-10
                                                        h-10
                                                        rounded-full
                                                        flex
                                                        items-center
                                                        justify-center
                                                        font-bold
                                                        bg-blue-100
                                                        text-blue-700
                                                        shrink-0
                                                    "
                                                >
                                                    <?= strtoupper(
                                                        substr(
                                                            $user['nama'],
                                                            0,
                                                            1
                                                        )
                                                    ) ?>
                                                </div>


                                                <div>

                                                    <p
                                                        class="
                                                            font-semibold
                                                            <?= $isLight
                                                                ? 'text-slate-800'
                                                                : 'text-white'
                                                            ?>
                                                        "
                                                    >
                                                        <?= htmlspecialchars(
                                                            $user['nama']
                                                        ) ?>
                                                    </p>

                                                    <p class="text-xs text-slate-400">
                                                        ID #<?= (int) $user['id'] ?>
                                                    </p>

                                                </div>

                                            </div>

                                        </td>


                                        <!-- Username -->

                                        <td
                                            class="
                                                px-6
                                                py-4
                                                text-sm
                                                <?= $isLight
                                                    ? 'text-slate-600'
                                                    : 'text-slate-300'
                                                ?>
                                            "
                                        >

                                            <?= htmlspecialchars(
                                                $user['username']
                                            ) ?>

                                        </td>


                                        <!-- Jabatan -->

                                        <td
                                            class="
                                                px-6
                                                py-4
                                                text-sm
                                                <?= $isLight
                                                    ? 'text-slate-600'
                                                    : 'text-slate-300'
                                                ?>
                                            "
                                        >

                                            <?= htmlspecialchars(
                                                $user['jabatan']
                                            ) ?>

                                        </td>


                                        <!-- Role -->

                                        <td class="px-6 py-4">

                                            <span
                                                class="
                                                    inline-flex
                                                    items-center
                                                    px-3
                                                    py-1.5
                                                    rounded-full
                                                    text-xs
                                                    font-semibold
                                                    <?= roleClass(
                                                        $user['role'],
                                                        $isLight
                                                    ) ?>
                                                "
                                            >

                                                <?= roleLabel(
                                                    $user['role']
                                                ) ?>

                                            </span>

                                        </td>


                                        <!-- Created -->

                                        <td
                                            class="
                                                px-6
                                                py-4
                                                text-sm
                                                whitespace-nowrap
                                                <?= $isLight
                                                    ? 'text-slate-500'
                                                    : 'text-slate-400'
                                                ?>
                                            "
                                        >

                                            <?= !empty(
                                                $user['created_at']
                                            )
                                                ? date(
                                                    'd M Y',
                                                    strtotime(
                                                        $user['created_at']
                                                    )
                                                )
                                                : '-'
                                            ?>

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

</body>

</html>