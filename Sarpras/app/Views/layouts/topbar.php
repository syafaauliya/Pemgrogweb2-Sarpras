<?php
/**
 * TOPBAR
 * AssetFlow - SIM Sarpras
 *
 * Fungsi:
 * 1. Menampilkan search
 * 2. Toggle Light / Dark
 * 3. Menampilkan notifikasi
 * 4. Menandai notifikasi sebagai sudah dibaca
 * 5. Menampilkan user yang sedang login
 * 6. Menampilkan role user
 * 7. Logout
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


/* =========================================================
   HELPER ESCAPE
   ========================================================= */

if (!function_exists('topbar_escape')) {

    function topbar_escape($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}


/* =========================================================
   HALAMAN & THEME
   ========================================================= */

$currentPage = $currentPage ?? 'dashboard';

$theme = $theme ?? 'dark';

$isLight = ($theme === 'light');

$search = $search ?? '';


/* =========================================================
   URL THEME
   ========================================================= */

$themeUrl =
    '?page=' . urlencode($currentPage)
    . '&theme=' . ($isLight ? 'dark' : 'light');

if (!empty($search)) {

    $themeUrl .=
        '&search=' . urlencode($search);
}


/* =========================================================
   DATA USER LOGIN
   ========================================================= */

$userId =
    $_SESSION['user_id']
    ?? null;

$userName =
    $_SESSION['nama']
    ?? '';

$userRole =
    $_SESSION['role']
    ?? '';

$userUsername =
    $_SESSION['username']
    ?? '';


/* =========================================================
   FALLBACK USER
   ========================================================= */

if (trim($userName) === '') {

    if ($userUsername !== '') {

        $userName = $userUsername;

    } else {

        $userName = 'Pengguna';

    }
}


if (trim($userRole) === '') {

    $userRole = 'Staff Administrasi';

}


/* =========================================================
   FORMAT ROLE
   ========================================================= */

$displayRole = $userRole;

if (strtolower($userRole) === 'admin') {

    $displayRole = 'Administrator';

} elseif (
    strtolower($userRole) === 'staff'
) {

    $displayRole = 'Staff Administrasi';

}


/* =========================================================
   INISIAL USER
   ========================================================= */

$nameParts = preg_split(
    '/\s+/',
    trim($userName)
);

if (
    is_array($nameParts) &&
    count($nameParts) >= 2
) {

    $initials =
        strtoupper(
            substr($nameParts[0], 0, 1) .
            substr($nameParts[1], 0, 1)
        );

} else {

    $initials =
        strtoupper(
            substr($userName, 0, 2)
        );

}


/* =========================================================
   NOTIFIKASI
   ========================================================= */

require_once __DIR__ . '/../../Models/Aset.php';

$notifications = [];

try {

    $notifications =
        Aset::getNotifications(5);

    if (!is_array($notifications)) {

        $notifications = [];

    }

} catch (Exception $e) {

    $notifications = [];

}


/* =========================================================
   DATA NOTIFIKASI
   ========================================================= */

$notificationCount =
    count($notifications);


$latestNotificationId =
    !empty($notifications)
        ? (int) $notifications[0]['id']
        : 0;


/*
 * Ambil semua ID notifikasi.
 * Nanti digunakan oleh JavaScript.
 */
$notificationIds = [];

foreach ($notifications as $notification) {

    if (isset($notification['id'])) {

        $notificationIds[] =
            (int) $notification['id'];

    }

}

?>


<!-- =========================================================
     TOPBAR
     ========================================================= -->

<header
    class="
        fixed
        top-0
        left-64
        right-0
        h-16
        z-40
        flex
        items-center
        justify-between
        px-8
        backdrop-blur-xl

        <?= $isLight
            ? 'bg-white/80 border-b border-slate-200/80 shadow-sm'
            : 'bg-[#0e1321]/80 border-b border-white/10 shadow-[0_4px_24px_rgba(0,0,0,0.3)]'
        ?>
    "
>


    <!-- =====================================================
         SEARCH
         ===================================================== -->

    <form
        action=""
        method="GET"
        class="flex items-center w-full max-w-md"
    >

        <input
            type="hidden"
            name="page"
            value="<?= topbar_escape($currentPage) ?>"
        >

        <input
            type="hidden"
            name="theme"
            value="<?= topbar_escape($theme) ?>"
        >


        <div
            class="relative w-full flex items-center"
        >

            <span
                class="
                    material-symbols-outlined
                    absolute
                    left-3.5
                    text-slate-400
                    text-[18px]
                "
            >
                search
            </span>


            <input
                type="text"
                name="search"
                value="<?= topbar_escape($search) ?>"
                placeholder="Cari data (nama, kode SN, lokasi, PIC...)"
                class="
                    w-full
                    pl-10
                    pr-14
                    py-2
                    rounded-xl
                    text-sm
                    focus:outline-none
                    focus:ring-2
                    focus:ring-blue-500/30
                    transition-all

                    <?= $isLight
                        ? 'bg-slate-100 border border-slate-200 text-slate-800 placeholder:text-slate-400 focus:bg-white'
                        : 'bg-white/5 border border-white/10 text-white placeholder:text-slate-500 focus:bg-white/10'
                    ?>
                "
            >


            <span
                class="
                    absolute
                    right-3
                    px-1.5
                    py-0.5
                    rounded
                    text-[10px]
                    font-mono

                    <?= $isLight
                        ? 'bg-white border border-slate-200 text-slate-400'
                        : 'bg-white/10 text-slate-400'
                    ?>
                "
            >
                Ctrl K
            </span>

        </div>

    </form>


    <!-- =====================================================
         RIGHT SIDE
         ===================================================== -->

    <div
        class="flex items-center gap-3"
    >


        <!-- =================================================
             THEME
             ================================================= -->

        <a
            href="<?= topbar_escape($themeUrl) ?>"
            class="
                flex
                items-center
                gap-1.5
                px-3
                py-1.5
                rounded-xl
                text-xs
                font-semibold
                border
                transition-all
                shadow-sm

                <?= $isLight
                    ? 'bg-slate-100 hover:bg-slate-200 text-slate-700 border-slate-200'
                    : 'bg-white/10 hover:bg-white/15 text-white border-white/10'
                ?>
            "
            title="Beralih ke mode <?= $isLight ? 'Dark' : 'Light' ?>"
        >

            <span
                class="material-symbols-outlined text-[16px]"
            >
                <?= $isLight
                    ? 'dark_mode'
                    : 'light_mode'
                ?>
            </span>

            <span>
                Mode: <?= $isLight ? 'Light' : 'Dark' ?>
            </span>

        </a>


        <!-- =================================================
             NOTIFICATION
             ================================================= -->

        <div
            class="relative"
            id="notificationWrapper"
        >

            <button
                type="button"
                onclick="toggleNotifications()"
                class="
                    relative
                    w-11
                    h-11
                    rounded-xl
                    flex
                    items-center
                    justify-center
                    transition-all

                    <?= $isLight
                        ? 'bg-slate-100 hover:bg-slate-200 text-slate-700'
                        : 'bg-white/5 hover:bg-white/10 text-white'
                    ?>
                "
                aria-label="Notifikasi"
            >

                <span
                    class="material-symbols-outlined"
                >
                    notifications
                </span>


                <?php if ($notificationCount > 0): ?>

                    <span
                        id="notificationBadge"
                        data-count="<?= $notificationCount ?>"
                        class="
                            absolute
                            -top-1
                            -right-1
                            min-w-[18px]
                            h-[18px]
                            px-1
                            rounded-full
                            bg-red-500
                            text-white
                            text-[9px]
                            font-bold
                            flex
                            items-center
                            justify-center
                            border-2

                            <?= $isLight
                                ? 'border-white'
                                : 'border-[#0e1321]'
                            ?>
                        "
                    >
                        <?= $notificationCount > 9
                            ? '9+'
                            : $notificationCount
                        ?>
                    </span>

                <?php endif; ?>

            </button>


            <!-- =============================================
                 PANEL NOTIFIKASI
                 ============================================= -->

            <div
                id="notificationPanel"
                class="
                    hidden
                    absolute
                    right-0
                    top-14
                    w-96
                    rounded-2xl
                    overflow-hidden
                    z-[100]

                    <?= $isLight
                        ? 'bg-white border border-slate-200 shadow-xl'
                        : 'bg-[#161b2a] border border-white/10 shadow-2xl'
                    ?>
                "
            >


                <!-- HEADER -->

                <div
                    class="
                        px-4
                        py-3
                        border-b

                        <?= $isLight
                            ? 'border-slate-200'
                            : 'border-white/10'
                        ?>
                    "
                >

                    <div
                        class="flex items-center justify-between"
                    >

                        <div>

                            <h3
                                class="
                                    font-semibold

                                    <?= $isLight
                                        ? 'text-slate-800'
                                        : 'text-white'
                                    ?>
                                "
                            >
                                Notifikasi
                            </h3>


                            <p
                                class="
                                    text-[11px]

                                    <?= $isLight
                                        ? 'text-slate-400'
                                        : 'text-slate-500'
                                    ?>
                                "
                            >
                                Aktivitas terbaru sistem
                            </p>

                        </div>


                        <?php if ($notificationCount > 0): ?>

                            <span
                                id="notificationCountLabel"
                                class="
                                    text-xs
                                    px-2
                                    py-1
                                    rounded-lg
                                    bg-blue-500/10
                                    text-blue-500
                                    font-semibold
                                "
                            >
                                <?= $notificationCount ?> aset
                            </span>

                        <?php endif; ?>

                    </div>

                </div>


                <!-- ISI NOTIFIKASI -->

                <div
                    class="max-h-[400px] overflow-y-auto"
                >

                    <?php if (empty($notifications)): ?>

                        <div
                            class="px-5 py-8 text-center"
                        >

                            <span
                                class="
                                    material-symbols-outlined
                                    text-4xl
                                    text-slate-400
                                "
                            >
                                notifications_off
                            </span>


                            <p
                                class="
                                    text-sm
                                    mt-2

                                    <?= $isLight
                                        ? 'text-slate-500'
                                        : 'text-slate-400'
                                    ?>
                                "
                            >
                                Belum ada notifikasi.
                            </p>

                        </div>

                    <?php else: ?>


                        <?php foreach (
                            $notifications
                            as $notification
                        ): ?>

                            <div
                                data-notification-id="<?= (int)($notification['id'] ?? 0) ?>"
                                class="
                                    notification-item
                                    px-4
                                    py-4
                                    border-b
                                    transition-all

                                    <?= $isLight
                                        ? 'border-slate-100 hover:bg-slate-50'
                                        : 'border-white/5 hover:bg-white/5'
                                    ?>
                                "
                            >

                                <div
                                    class="flex gap-3"
                                >

                                    <!-- ICON -->

                                    <div
                                        class="
                                            w-9
                                            h-9
                                            rounded-lg
                                            bg-blue-500/10
                                            text-blue-500
                                            flex
                                            items-center
                                            justify-center
                                            shrink-0
                                        "
                                    >

                                        <span
                                            class="
                                                material-symbols-outlined
                                                text-[20px]
                                            "
                                        >
                                            inventory_2
                                        </span>

                                    </div>


                                    <!-- CONTENT -->

                                    <div
                                        class="flex-1 min-w-0"
                                    >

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
                                            <?= topbar_escape(
                                                $notification['aktivitas']
                                                ?? 'Aktivitas Aset'
                                            ) ?>
                                        </p>


                                        <p
                                            class="
                                                text-xs
                                                mt-1
                                                leading-relaxed

                                                <?= $isLight
                                                    ? 'text-slate-500'
                                                    : 'text-slate-400'
                                                ?>
                                            "
                                        >
                                            <?= topbar_escape(
                                                $notification['keterangan']
                                                ?? ''
                                            ) ?>
                                        </p>


                                        <?php if (
                                            !empty(
                                                $notification['nama_aset']
                                            )
                                        ): ?>

                                            <p
                                                class="
                                                    text-[11px]
                                                    text-blue-500
                                                    font-medium
                                                    mt-2
                                                "
                                            >
                                                <?= topbar_escape(
                                                    $notification['nama_aset']
                                                ) ?>
                                            </p>

                                        <?php endif; ?>


                                        <?php if (
                                            !empty(
                                                $notification['kode_aset']
                                            )
                                        ): ?>

                                            <p
                                                class="
                                                    text-[10px]
                                                    mt-1

                                                    <?= $isLight
                                                        ? 'text-slate-400'
                                                        : 'text-slate-500'
                                                    ?>
                                                "
                                            >
                                                Kode:
                                                <?= topbar_escape(
                                                    $notification['kode_aset']
                                                ) ?>
                                            </p>

                                        <?php endif; ?>


                                        <?php if (
                                            !empty(
                                                $notification['kondisi']
                                            )
                                        ): ?>

                                            <div class="mt-2">

                                                <span
                                                    class="
                                                        inline-flex
                                                        items-center
                                                        px-2
                                                        py-1
                                                        rounded-md
                                                        text-[10px]
                                                        font-medium

                                                        <?= strtolower(
                                                            $notification['kondisi']
                                                        ) === 'baik'
                                                            ? 'bg-emerald-500/10 text-emerald-500'
                                                            : 'bg-amber-500/10 text-amber-500'
                                                        ?>
                                                    "
                                                >
                                                    Kondisi:
                                                    <?= topbar_escape(
                                                        $notification['kondisi']
                                                    ) ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>

                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>

        </div>


        <!-- =================================================
             USER PROFILE
             ================================================= -->

        <div
            class="
                flex
                items-center
                gap-2.5
                pl-3
                border-l

                <?= $isLight
                    ? 'border-slate-200'
                    : 'border-white/10'
                ?>
            "
        >


            <!-- AVATAR -->

            <div
                class="
                    w-9
                    h-9
                    rounded-full
                    bg-gradient-to-tr
                    from-blue-500
                    to-purple-500
                    flex
                    items-center
                    justify-center
                    text-white
                    font-bold
                    text-xs
                    shadow-md
                "
                title="<?= topbar_escape($userName) ?>"
            >
                <?= topbar_escape($initials) ?>
            </div>


            <!-- DATA USER -->

            <div
                class="hidden md:flex flex-col text-left"
            >

                <span
                    class="
                        text-xs
                        font-bold
                        leading-tight

                        <?= $isLight
                            ? 'text-slate-800'
                            : 'text-white'
                        ?>
                    "
                >
                    <?= topbar_escape($userName) ?>
                </span>


                <span
                    class="
                        text-[10px]
                        leading-tight
                        text-slate-400
                    "
                >
                    <?= topbar_escape($displayRole) ?>
                </span>

            </div>


            <!-- LOGOUT -->

            <a
                href="logout.php"
                title="Keluar dari sistem"
                class="
                    ml-2
                    w-9
                    h-9
                    rounded-lg
                    flex
                    items-center
                    justify-center
                    transition

                    <?= $isLight
                        ? 'text-slate-500 hover:bg-red-50 hover:text-red-500'
                        : 'text-slate-400 hover:bg-red-500/10 hover:text-red-400'
                    ?>
                "
            >

                <span
                    class="
                        material-symbols-outlined
                        text-[20px]
                    "
                >
                    logout
                </span>

            </a>

        </div>

    </div>

</header>



<!-- =========================================================
     POPUP NOTIFIKASI OTOMATIS
     ========================================================= -->

<?php if (!empty($notifications)): ?>

<div
    id="notificationPopup"
    data-latest-id="<?= $latestNotificationId ?>"
    class="
        fixed
        top-20
        right-8
        w-96
        z-[200]
        rounded-2xl
        overflow-hidden

        <?= $isLight
            ? 'bg-white border border-slate-200 shadow-2xl'
            : 'bg-[#161b2a] border border-white/10 shadow-2xl'
        ?>
    "
>


    <!-- HEADER -->

    <div
        class="
            px-4
            py-3
            flex
            items-center
            justify-between
            border-b

            <?= $isLight
                ? 'border-slate-200'
                : 'border-white/10'
            ?>
        "
    >

        <div
            class="flex items-center gap-3"
        >

            <div
                class="
                    w-9
                    h-9
                    rounded-xl
                    bg-blue-500/10
                    flex
                    items-center
                    justify-center
                "
            >

                <span
                    class="
                        material-symbols-outlined
                        text-blue-500
                    "
                >
                    notifications_active
                </span>

            </div>


            <div>

                <h3
                    class="
                        text-sm
                        font-bold

                        <?= $isLight
                            ? 'text-slate-800'
                            : 'text-white'
                        ?>
                    "
                >
                    Notifikasi Baru
                </h3>


                <p
                    class="
                        text-[10px]

                        <?= $isLight
                            ? 'text-slate-400'
                            : 'text-slate-500'
                        ?>
                    "
                >
                    Ada <?= $notificationCount ?>
                    data aset terbaru
                </p>

            </div>

        </div>


        <button
            type="button"
            onclick="closeNotificationPopup()"
            class="
                w-7
                h-7
                rounded-lg
                flex
                items-center
                justify-center

                <?= $isLight
                    ? 'hover:bg-slate-100 text-slate-500'
                    : 'hover:bg-white/10 text-slate-400'
                ?>
            "
        >

            <span
                class="
                    material-symbols-outlined
                    text-[18px]
                "
            >
                close
            </span>

        </button>

    </div>


    <!-- ISI -->

    <div
        class="max-h-[300px] overflow-y-auto"
    >

        <?php foreach (
            array_slice($notifications, 0, 3)
            as $notification
        ): ?>

            <div
                data-notification-id="<?= (int)($notification['id'] ?? 0) ?>"
                class="
                    popup-notification-item
                    px-4
                    py-3
                    border-b

                    <?= $isLight
                        ? 'border-slate-100 hover:bg-slate-50'
                        : 'border-white/5 hover:bg-white/5'
                    ?>
                "
            >

                <div
                    class="flex gap-3"
                >

                    <div
                        class="
                            w-8
                            h-8
                            rounded-lg
                            bg-blue-500/10
                            flex
                            items-center
                            justify-center
                            shrink-0
                        "
                    >

                        <span
                            class="
                                material-symbols-outlined
                                text-blue-500
                                text-[18px]
                            "
                        >
                            inventory_2
                        </span>

                    </div>


                    <div
                        class="flex-1 min-w-0"
                    >

                        <p
                            class="
                                text-xs
                                font-semibold

                                <?= $isLight
                                    ? 'text-slate-800'
                                    : 'text-white'
                                ?>
                            "
                        >
                            <?= topbar_escape(
                                $notification['aktivitas']
                                ?? 'Aset Baru'
                            ) ?>
                        </p>


                        <p
                            class="
                                text-[11px]
                                mt-1

                                <?= $isLight
                                    ? 'text-slate-500'
                                    : 'text-slate-400'
                                ?>
                            "
                        >
                            <?= topbar_escape(
                                $notification['keterangan']
                                ?? ''
                            ) ?>
                        </p>


                        <?php if (
                            !empty(
                                $notification['nama_aset']
                            )
                        ): ?>

                            <p
                                class="
                                    text-[10px]
                                    text-blue-500
                                    font-medium
                                    mt-1
                                "
                            >
                                <?= topbar_escape(
                                    $notification['nama_aset']
                                ) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    </div>


    <!-- FOOTER -->

    <div
        class="
            px-4
            py-2.5

            <?= $isLight
                ? 'bg-slate-50'
                : 'bg-white/[0.02]'
            ?>
        "
    >

        <button
            type="button"
            onclick="
                closeNotificationPopup();
                toggleNotifications();
            "
            class="
                w-full
                text-center
                text-xs
                font-semibold
                text-blue-500
                hover:text-blue-400
            "
        >
            Lihat semua notifikasi
        </button>

    </div>

</div>

<?php endif; ?>



<!-- =========================================================
     JAVASCRIPT
     ========================================================= -->

<script>

/* =========================================================
   TOGGLE PANEL NOTIFIKASI
   ========================================================= */

function toggleNotifications()
{
    const panel =
        document.getElementById(
            'notificationPanel'
        );

    if (!panel) {
        return;
    }


    const isOpening =
        panel.classList.contains('hidden');


    panel.classList.toggle('hidden');


    /*
     * Jika panel dibuka,
     * tandai semua notifikasi sebagai sudah dibaca.
     */

    if (isOpening) {

        markNotificationsAsRead();

    }
}



/* =========================================================
   TANDAI NOTIFIKASI SEBAGAI SUDAH DIBACA
   ========================================================= */

function markNotificationsAsRead()
{
    const items =
        document.querySelectorAll(
            '.notification-item'
        );


    if (!items.length) {
        return;
    }


    let readIds = [];


    try {

        readIds =
            JSON.parse(
                localStorage.getItem(
                    'readNotificationIds'
                ) || '[]'
            );

    } catch (error) {

        readIds = [];

    }


    items.forEach(function(item)
    {

        const id =
            item.getAttribute(
                'data-notification-id'
            );


        if (
            id &&
            !readIds.includes(id)
        ) {

            readIds.push(id);

        }


        /*
         * Tandai secara visual sebagai sudah dibaca.
         */

        item.classList.add(
            'opacity-70'
        );

    });


    /*
     * Simpan ke browser.
     */

    localStorage.setItem(
        'readNotificationIds',
        JSON.stringify(readIds)
    );


    /*
     * Hapus badge.
     */

    const badge =
        document.getElementById(
            'notificationBadge'
        );


    if (badge) {
        badge.remove();
    }


    /*
     * Hapus angka "X aset".
     */

    const countLabel =
        document.getElementById(
            'notificationCountLabel'
        );


    if (countLabel) {

        countLabel.textContent =
            'Sudah dibaca';

    }
}



/* =========================================================
   UPDATE NOTIFIKASI BELUM DIBACA
   ========================================================= */

function updateUnreadNotifications()
{
    const items =
        document.querySelectorAll(
            '.notification-item'
        );


    const badge =
        document.getElementById(
            'notificationBadge'
        );


    let readIds = [];


    try {

        readIds =
            JSON.parse(
                localStorage.getItem(
                    'readNotificationIds'
                ) || '[]'
            );

    } catch (error) {

        readIds = [];

    }


    let unreadCount = 0;


    items.forEach(function(item)
    {

        const id =
            item.getAttribute(
                'data-notification-id'
            );


        if (
            id &&
            readIds.includes(id)
        ) {

            item.classList.add(
                'opacity-70'
            );

        } else {

            unreadCount++;

        }

    });


    /*
     * Tidak ada unread.
     */

    if (unreadCount === 0) {

        if (badge) {
            badge.remove();
        }

        return;
    }


    /*
     * Update badge.
     */

    if (badge) {

        badge.textContent =
            unreadCount > 9
                ? '9+'
                : unreadCount;

    }
}



/* =========================================================
   CLOSE POPUP
   ========================================================= */

function closeNotificationPopup()
{
    const popup =
        document.getElementById(
            'notificationPopup'
        );


    if (!popup) {
        return;
    }


    const latestId =
        popup.getAttribute(
            'data-latest-id'
        );


    if (latestId) {

        localStorage.setItem(
            'lastClosedNotificationId',
            latestId
        );

    }


    popup.remove();
}



/* =========================================================
   SAAT HALAMAN SELESAI DIMUAT
   ========================================================= */

document.addEventListener(
    'DOMContentLoaded',
    function ()
    {

        /*
         * Periksa notifikasi yang sudah dibaca.
         */

        updateUnreadNotifications();


        const popup =
            document.getElementById(
                'notificationPopup'
            );


        if (!popup) {
            return;
        }


        const latestId =
            parseInt(
                popup.getAttribute(
                    'data-latest-id'
                ) || '0'
            );


        const lastClosedId =
            parseInt(
                localStorage.getItem(
                    'lastClosedNotificationId'
                ) || '0'
            );


        let readIds = [];


        try {

            readIds =
                JSON.parse(
                    localStorage.getItem(
                        'readNotificationIds'
                    ) || '[]'
                );

        } catch (error) {

            readIds = [];

        }


        /*
         * Kalau aset terbaru sudah dibaca
         * atau popup sebelumnya sudah ditutup,
         * jangan tampilkan popup lagi.
         */

        if (
            latestId <= lastClosedId ||
            readIds.includes(
                String(latestId)
            )
        ) {

            popup.remove();

        }

    }
);



/* =========================================================
   KLIK DI LUAR PANEL
   ========================================================= */

document.addEventListener(
    'click',
    function (event)
    {

        const wrapper =
            document.getElementById(
                'notificationWrapper'
            );


        const panel =
            document.getElementById(
                'notificationPanel'
            );


        if (
            wrapper &&
            panel &&
            !wrapper.contains(
                event.target
            )
        ) {

            panel.classList.add(
                'hidden'
            );

        }

    }
);



/* =========================================================
   CTRL + K
   ========================================================= */

document.addEventListener(
    'keydown',
    function (event)
    {

        if (
            (
                event.ctrlKey ||
                event.metaKey
            ) &&
            event.key.toLowerCase() === 'k'
        ) {

            event.preventDefault();


            const searchInput =
                document.querySelector(
                    'input[name="search"]'
                );


            if (searchInput) {

                searchInput.focus();
                searchInput.select();

            }

        }

    }
);

</script>x`