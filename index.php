<?php
// index.php - BARDIR (Barbershop Operation, POS & Payroll System)
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/CommissionService.php';

// Sinkronisasi session dengan data database terbaru
if (isset($_SESSION['user']['id'])) {
    try {
        $db = Database::getConnection();
        $stmtMe = $db->prepare("SELECT id, name, email, role, barber_id FROM users WHERE id = ? LIMIT 1");
        $stmtMe->execute([$_SESSION['user']['id']]);
        $fresh = $stmtMe->fetch();
        if ($fresh) {
            $_SESSION['user'] = $fresh;
        }
    } catch (Exception $e) {}
}

$currentUser = getCurrentUser();

include __DIR__ . '/views/partials/head.php';
?>
<body>

<?php /* Layar Login */ ?>
<?php include __DIR__ . '/views/partials/login.php'; ?>

<!-- ================= APP WRAPPER ================= -->
<div id="appWrapper" class="<?= $currentUser ? '' : 'hidden' ?> flex flex-col min-h-screen">

    <?php /* Header Atas */ ?>
    <?php include __DIR__ . '/views/partials/header.php'; ?>

    <!-- ── MAIN LAYOUT ── -->
    <div class="flex flex-1">

        <?php /* Sidebar Desktop */ ?>
        <?php include __DIR__ . '/views/partials/sidebar.php'; ?>

        <!-- MAIN CONTENT -->
        <main class="flex-1 overflow-y-auto">
            <div class="max-w-5xl mx-auto p-4 sm:p-6 space-y-5 pb-24 lg:pb-8">
                <?php include __DIR__ . '/views/tabs/dashboard.php'; ?>
                <?php include __DIR__ . '/views/tabs/transactions.php'; ?>
                <?php include __DIR__ . '/views/tabs/payroll.php'; ?>
                <?php include __DIR__ . '/views/tabs/services.php'; ?>
                <?php include __DIR__ . '/views/tabs/barbers.php'; ?>
                <?php include __DIR__ . '/views/tabs/users.php'; ?>
                <?php include __DIR__ . '/views/tabs/queue.php'; ?>
                <?php include __DIR__ . '/views/tabs/stock.php'; ?>
            </div>
        </main>
    </div>

    <?php /* Navigasi Bawah Mobile */ ?>
    <?php include __DIR__ . '/views/partials/bottom-nav.php'; ?>

</div><!-- /appWrapper -->

<!-- ================= MODALS ================= -->
<?php include __DIR__ . '/views/partials/modal-pos.php'; ?>
<?php include __DIR__ . '/views/partials/modal-receipt.php'; ?>
<?php include __DIR__ . '/views/partials/modal-queue.php'; ?>
<?php include __DIR__ . '/views/partials/modals-crud.php'; ?>

<!-- ================= TOAST NOTIFICATION CONTAINER ================= -->
<div id="toast-container" class="fixed top-5 right-5 z-[9999] flex flex-col gap-2 max-w-sm pointer-events-none"></div>

<!-- ================= SCRIPTS ================= -->
<?php include __DIR__ . '/views/partials/scripts.php'; ?>
</body>
</html>
