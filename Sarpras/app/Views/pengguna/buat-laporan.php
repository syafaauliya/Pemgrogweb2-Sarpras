<?php
if (session_status() === PHP_SESSION_NONE) {

    session_start();

}
$theme = $theme ?? 'dark';

$isLight = ($theme === 'light');



$namaUser = $_SESSION['nama']

    ?? $_SESSION['username']

    ?? 'Pengguna';



$role = $_SESSION['role'] ?? '';



$roleLabel = match ($role) {

    'guru' => 'Guru',

    'siswa' => 'Siswa',

    default => 'Pengguna'

};



$error = $error ?? '';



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

        Buat Laporan - AssetFlow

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





<!-- ================================================= -->

<!-- SIDEBAR -->
<aside class="fixed inset-y-0 left-0 z-40 hidden w-64 border-r md:flex md:flex-col <?= $isLight ? 'bg-white border-slate-200' : 'bg-[#111827] border-white/10' ?>">
    <div class="flex items-center gap-3 px-5 py-5">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-600/20">
            <span class="material-symbols-outlined">domain</span>
        </div>
        <div>
            <p class="font-bold <?= $isLight ? 'text-slate-800' : 'text-white' ?>">AssetFlow</p>
            <p class="text-[10px] font-bold tracking-[0.18em] text-blue-500">SIM SARPRAS</p>
        </div>
    </div>
    <div class="mx-4 mb-6 rounded-xl border p-3 <?= $isLight ? 'border-slate-200 bg-slate-50' : 'border-white/10 bg-white/5' ?>">
        <p class="text-xs font-semibold <?= $isLight ? 'text-slate-700' : 'text-slate-200' ?>">SMK Setia Gama</p>
        <p class="mt-1 text-[11px] text-slate-400">Academic Asset Portal</p>
    </div>
    <nav class="flex-1 space-y-2 px-3">
        <a href="index.php?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition <?= $isLight ? 'text-slate-500 hover:bg-slate-100 hover:text-blue-600' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
            <span class="material-symbols-outlined">dashboard</span> Dashboard
        </a>
        <a href="index.php?page=buat-laporan&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-blue-600/20">
            <span class="material-symbols-outlined">add_circle</span> Buat Laporan
        </a>
        <a href="index.php?page=laporan-saya&theme=<?= urlencode($theme) ?>" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-semibold transition <?= $isLight ? 'text-slate-500 hover:bg-slate-100 hover:text-blue-600' : 'text-slate-400 hover:bg-white/5 hover:text-white' ?>">
            <span class="material-symbols-outlined">description</span> Laporan Saya
        </a>
    </nav>
</aside>

<!-- TOPBAR -->

<!-- ================================================= -->



<header

    class="

        fixed

        top-0

        left-64

        right-0

        z-50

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



    <!-- PAGE TITLE -->
    <div class="min-w-0">
        <p class="font-bold <?= $isLight ? 'text-slate-800' : 'text-white' ?>">Portal Pengguna</p>
        <p class="text-xs text-slate-400">Sistem Informasi Sarana dan Prasarana</p>
    </div>


    <!-- RIGHT -->



    <div class="flex items-center gap-3">





        <!-- THEME -->



        <a

            href="?page=buat-laporan&theme=<?= $isLight ? 'dark' : 'light' ?>"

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

                <?= $isLight

                    ? 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'

                    : 'bg-[#161b2a] border-white/10 text-slate-300 hover:bg-white/5'

                ?>

            "

        >



            <span class="material-symbols-outlined text-[19px]">



                <?= $isLight

                    ? 'dark_mode'

                    : 'light_mode'

                ?>



            </span>



            <span>



                Mode:

                <?= $isLight ? 'Light' : 'Dark' ?>



            </span>



        </a>





        <!-- USER -->



        <div class="flex items-center gap-3">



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

                    <?= htmlspecialchars($roleLabel) ?>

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



<main class="pt-24 px-4 pb-10 md:ml-64 md:px-8">



    <div class="max-w-5xl mx-auto">





        <!-- BACK BUTTON -->
        <a href="index.php?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>"
           class="mb-5 inline-flex items-center gap-2 rounded-xl border px-3 py-2 text-sm font-semibold transition <?= $isLight ? 'border-slate-200 bg-white text-blue-600 hover:bg-blue-50' : 'border-white/10 bg-white/5 text-blue-400 hover:bg-white/10' ?>">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Dashboard
        </a>

        <!-- BREADCRUMB -->



        <div

            class="

                flex

                items-center

                gap-2

                text-sm

                mb-6

            "

        >



            <a

                href="?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>"

                class="

                    text-blue-500

                    hover:text-blue-600

                    transition

                "

            >

                Dashboard

            </a>



            <span class="text-slate-400">

                /

            </span>



            <span

                class="<?= $isLight

                    ? 'text-slate-500'

                    : 'text-slate-400'

                ?>"

            >

                Buat Laporan

            </span>



        </div>





        <!-- HEADER -->



        <div class="mb-8">



            <p class="

                text-sm

                text-blue-500

                font-semibold

                mb-1

            ">

                Pelaporan Kerusakan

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

                Buat Laporan Kerusakan

            </h1>



            <p

                class="

                    mt-2

                    <?= $isLight

                        ? 'text-slate-500'

                        : 'text-slate-400'

                    ?>

                "

            >

                Laporkan kerusakan fasilitas atau aset

                sekolah yang Anda temukan.

            </p>



        </div>





        <!-- ERROR -->



        <?php if ($error !== ''): ?>



            <div

                class="

                    mb-6

                    p-4

                    rounded-xl

                    border

                    flex

                    items-start

                    gap-3

                    <?= $isLight

                        ? 'bg-red-50 border-red-200 text-red-700'

                        : 'bg-red-950/40 border-red-800 text-red-300'

                    ?>

                "

            >



                <span class="material-symbols-outlined">

                    error

                </span>



                <div>



                    <p class="font-semibold">

                        Laporan gagal dikirim

                    </p>



                    <p class="text-sm mt-1">

                        <?= htmlspecialchars($error) ?>

                    </p>



                </div>



            </div>



        <?php endif; ?>





        <!-- FORM CARD -->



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





            <!-- CARD HEADER -->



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



                <div class="flex items-center gap-3">



                    <div

                        class="

                            w-11

                            h-11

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



                        <span class="material-symbols-outlined">

                            report_problem

                        </span>



                    </div>



                    <div>



                        <h2 class="text-lg font-bold">

                            Informasi Laporan

                        </h2>



                        <p class="text-sm text-slate-400">

                            Lengkapi informasi kerusakan dengan jelas.

                        </p>



                    </div>



                </div>



            </div>





            <!-- FORM -->



            <form

                action="?page=buat-laporan&theme=<?= urlencode($theme) ?>"

                method="POST"

                enctype="multipart/form-data"

                class="p-6"

            >





                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">





                    <!-- JUDUL -->



                    <div class="md:col-span-2">



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Judul Laporan

                            <span class="text-red-500">*</span>

                        </label>



                        <input

                            type="text"

                            name="judul"

                            value="<?= htmlspecialchars(

                                $_POST['judul'] ?? ''

                            ) ?>"

                            placeholder="Contoh: Proyektor tidak menyala"

                            required

                            class="

                                w-full

                                px-4

                                py-3

                                rounded-xl

                                border

                                outline-none

                                transition

                                <?= $isLight

                                    ? 'bg-white border-slate-200 text-slate-800 focus:border-blue-500'

                                    : 'bg-[#0f172a] border-white/10 text-white focus:border-blue-500'

                                ?>

                            "

                        >



                    </div>





                    <!-- LOKASI -->



                    <div>



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Lokasi

                            <span class="text-red-500">*</span>

                        </label>



                        <select

                            name="lokasi_id"

                            required

                            class="

                                w-full

                                px-4

                                py-3

                                rounded-xl

                                border

                                outline-none

                                transition

                                <?= $isLight

                                    ? 'bg-white border-slate-200 text-slate-800 focus:border-blue-500'

                                    : 'bg-[#0f172a] border-white/10 text-white focus:border-blue-500'

                                ?>

                            "

                        >



                            <option value="">

                                Pilih lokasi

                            </option>



                          <?php foreach ($lokasi as $item): ?>

                            <option value="<?= $item['id'] ?>">

                                <?= htmlspecialchars($item['nama_ruang']) ?>

                                <?php if (!empty($item['kode'])): ?>

                                    - <?= htmlspecialchars($item['kode']) ?>

                                <?php endif; ?>

                            </option>

                        <?php endforeach; ?>

                        </select>



                    </div>





                    <!-- ASET -->



                    <div>



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Aset

                            <span

                                class="text-xs text-slate-400 font-normal"

                            >

                                (Opsional)

                            </span>

                        </label>



                        <select

                            name="aset_id"

                            class="

                                w-full

                                px-4

                                py-3

                                rounded-xl

                                border

                                outline-none

                                transition

                                <?= $isLight

                                    ? 'bg-white border-slate-200 text-slate-800 focus:border-blue-500'

                                    : 'bg-[#0f172a] border-white/10 text-white focus:border-blue-500'

                                ?>

                            "

                        >



                            <option value="">

                                Tidak memilih aset

                            </option>



                            <?php foreach ($aset as $item): ?>



                                <option

                                    value="<?= (int) $item['id'] ?>"

                                    <?= (

                                        (int) ($_POST['aset_id'] ?? 0)

                                        ===

                                        (int) $item['id']

                                    )

                                        ? 'selected'

                                        : ''

                                    ?>

                                >



                                    <?= htmlspecialchars(

                                        $item['nama_aset']

                                    ) ?>



                                    -

                                    <?= htmlspecialchars(

                                        $item['kode_aset']

                                    ) ?>



                                </option>



                            <?php endforeach; ?>



                        </select>



                    </div>





                    <!-- JENIS KERUSAKAN -->



                    <div class="md:col-span-2">



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Jenis Kerusakan

                            <span class="text-red-500">*</span>

                        </label>



                        <input

                            type="text"

                            name="jenis_kerusakan"

                            value="<?= htmlspecialchars(

                                $_POST['jenis_kerusakan'] ?? ''

                            ) ?>"

                            placeholder="Contoh: Kerusakan listrik, perangkat tidak menyala, kerusakan fisik"

                            required

                            class="

                                w-full

                                px-4

                                py-3

                                rounded-xl

                                border

                                outline-none

                                transition

                                <?= $isLight

                                    ? 'bg-white border-slate-200 text-slate-800 focus:border-blue-500'

                                    : 'bg-[#0f172a] border-white/10 text-white focus:border-blue-500'

                                ?>

                            "

                        >



                    </div>





                    <!-- DESKRIPSI -->



                    <div class="md:col-span-2">



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Deskripsi Kerusakan

                            <span class="text-red-500">*</span>

                        </label>



                        <textarea

                            name="deskripsi"

                            rows="6"

                            placeholder="Jelaskan kondisi atau kerusakan yang terjadi secara detail..."

                            required

                            class="

                                w-full

                                px-4

                                py-3

                                rounded-xl

                                border

                                outline-none

                                resize-none

                                transition

                                <?= $isLight

                                    ? 'bg-white border-slate-200 text-slate-800 focus:border-blue-500'

                                    : 'bg-[#0f172a] border-white/10 text-white focus:border-blue-500'

                                ?>

                            "

                        ><?= htmlspecialchars(

                            $_POST['deskripsi'] ?? ''

                        ) ?></textarea>



                    </div>





                    <!-- FOTO -->



                    <div class="md:col-span-2">



                        <label

                            class="block text-sm font-semibold mb-2"

                        >

                            Foto Kerusakan

                            <span

                                class="text-xs text-slate-400 font-normal"

                            >

                                (Opsional)

                            </span>

                        </label>



                        <div

                            class="

                                rounded-xl

                                border

                                border-dashed

                                p-6

                                text-center

                                <?= $isLight

                                    ? 'border-slate-300 bg-slate-50'

                                    : 'border-white/10 bg-white/[0.02]'

                                ?>

                            "

                        >



                            <span

                                class="

                                    material-symbols-outlined

                                    text-4xl

                                    <?= $isLight

                                        ? 'text-slate-400'

                                        : 'text-slate-500'

                                    ?>

                                "

                            >

                                image

                            </span>



                            <p class="text-sm font-medium mt-2">

                                Upload foto kerusakan

                            </p>



                            <p class="text-xs text-slate-400 mt-1">

                                JPG, PNG, atau WEBP. Maksimal 2 MB.

                            </p>



                            <input

                                type="file"

                                name="foto"

                                accept="image/jpeg,image/png,image/webp"

                                class="

                                    mt-4

                                    block

                                    w-full

                                    text-sm

                                    <?= $isLight

                                        ? 'text-slate-600'

                                        : 'text-slate-400'

                                    ?>

                                "

                            >



                        </div>



                    </div>



                </div>





                <!-- INFORMATION -->



                <div

                    class="

                        mt-6

                        p-4

                        rounded-xl

                        flex

                        items-start

                        gap-3

                        <?= $isLight

                            ? 'bg-blue-50 border border-blue-100 text-blue-800'

                            : 'bg-blue-500/10 border border-blue-500/20 text-blue-200'

                        ?>

                    "

                >



                    <span class="material-symbols-outlined">

                        info

                    </span>



                    <div>



                        <p class="text-sm font-semibold">

                            Informasi

                        </p>



                        <p class="text-sm mt-1 opacity-80">

                            Setelah laporan dikirim, status awal

                            akan menjadi

                            <strong>Menunggu</strong>.

                            Admin akan memverifikasi dan

                            menindaklanjuti laporan Anda.

                        </p>



                    </div>



                </div>





                <!-- BUTTON -->



                <div

                    class="

                        flex

                        justify-end

                        gap-3

                        mt-8

                        pt-6

                        border-t

                        <?= $isLight

                            ? 'border-slate-200'

                            : 'border-white/10'

                        ?>

                    "

                >



                    <a

                        href="?page=pengguna-dashboard&theme=<?= urlencode($theme) ?>"

                        class="

                            px-5

                            py-3

                            rounded-xl

                            font-semibold

                            transition

                            <?= $isLight

                                ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'

                                : 'bg-white/5 text-slate-300 hover:bg-white/10'

                            ?>

                        "

                    >

                        Batal

                    </a>





                    <button

                        type="submit"

                        class="

                            px-5

                            py-3

                            rounded-xl

                            bg-gradient-to-r

                            from-blue-600

                            to-indigo-600

                            hover:from-blue-700

                            hover:to-indigo-700

                            text-white

                            font-semibold

                            shadow-lg

                            flex

                            items-center

                            gap-2

                            transition

                        "

                    >



                        <span class="material-symbols-outlined">

                            send

                        </span>



                        Kirim Laporan



                    </button>



                </div>



            </form>



        </div>



    </div>



</main>



</body>



</html>