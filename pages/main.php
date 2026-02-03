<?php
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: ' . APP_URL . '/pages/login.php');
    exit;
}
?>
<?php
$title = 'แดชบอร์ด - ' . APP_NAME;
include '../includes/head.php';
?>
<?php include '../includes/header.php'; ?>

<?php
// Determine the target page based on role
$role = $_SESSION['role'] ?? 'vendor'; // Default to vendor if not set
$targetPage = ($role === 'sa') ? 'verify_bill.php' : 'show_bill.php';

$categories = [
    [
        'key' => 'material',
        'title' => 'Material'
    ],
    [
        'key' => 'general',
        'title' => 'General Purchase'
    ],
    [
        'key' => 'others',
        'title' => 'Others'
    ],
];
?>

<main id="app-content" class="container mx-auto p-6 flex-grow h-full">
    <div class="flex justify-center justify-items-center items-center gap-8 mt-[15vh]">

        <?php foreach ($categories as $cat): ?>
            <a href="<?= $targetPage ?>?category=<?= $cat['key'] ?>" class="card w-80 aspect-square bg-base-100 shadow-xl
                      hover:scale-105 transition-all duration-300 cursor-pointer">

                <div class="card-body items-center justify-center text-center">
                    <h1 class="card-title text-2xl 2xl:text-4xl font-bold">
                        <?= htmlspecialchars($cat['title']) ?>
                    </h1>
                </div>

            </a>
        <?php endforeach; ?>

    </div>
</main>

<?php include '../includes/footer.php'; ?>
</body>

</html>