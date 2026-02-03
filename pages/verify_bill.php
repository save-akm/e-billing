<?php
require_once '../includes/config.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Check if user is SA
if (isset($_SESSION['role']) && $_SESSION['role'] !== 'sa') {
    // If Vendor tries to access, redirect to create_bill or main
    header('Location: main.php');
    exit;
}

$category = $_GET['category'] ?? 'all';
$categoryLabels = [
    'material' => 'Material',
    'general' => 'General Purchase',
    'others' => 'Others',
    'all' => 'ทั้งหมด'
];
$title = $categoryLabels[$category] ?? 'ทั้งหมด';
?>
include '../includes/head.php';
?>
<?php include '../includes/header.php'; ?>

<main class="container mx-auto p-6 flex-grow">
    <div class="text-sm breadcrumbs mb-4">
        <ul>
            <li><a href="main.php">หน้าหลัก</a></li>
            <li>ตรวจสอบบิล</li>
            <li>
                <?php echo htmlspecialchars($title); ?>
            </li>
        </ul>
    </div>

    <div class="card bg-base-100 shadow-xl w-full">
        <div class="card-body">
            <div class="flex justify-between items-center mb-6">
                <h2 class="card-title text-2xl">
                    รายการรอตรวจสอบ: <span class="text-primary">
                        <?php echo htmlspecialchars($title); ?>
                    </span>
                </h2>
                <div class="flex gap-2">
                    <button class="btn btn-sm btn-outline">Filter</button>
                    <button class="btn btn-sm btn-outline">Export</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <!-- head -->
                    <thead>
                        <tr>
                            <th>วันที่</th>
                            <th>เลขที่เอกสาร</th>
                            <th>Vendor</th>
                            <th>หมวดหมู่</th>
                            <th>จำนวนเงิน</th>
                            <th>สถานะ</th>
                            <th>จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Mock Data -->
                        <tr>
                            <td>29/01/2026</td>
                            <td class="font-mono">INV-20260129-001</td>
                            <td>Vendor A Co., Ltd.</td>
                            <td><span class="badge badge-ghost">Material</span></td>
                            <td class="text-right">15,000.00</td>
                            <td><span class="badge badge-warning">รอตรวจสอบ</span></td>
                            <td>
                                <button class="btn btn-xs btn-success text-white">อนุมัติ</button>
                                <button class="btn btn-xs btn-error text-white">ปฏิเสธ</button>
                            </td>
                        </tr>
                        <tr>
                            <td>28/01/2026</td>
                            <td class="font-mono">INV-20260128-052</td>
                            <td>Office Supply Store</td>
                            <td><span class="badge badge-ghost">General</span></td>
                            <td class="text-right">2,450.00</td>
                            <td><span class="badge badge-warning">รอตรวจสอบ</span></td>
                            <td>
                                <button class="btn btn-xs btn-success text-white">อนุมัติ</button>
                                <button class="btn btn-xs btn-error text-white">ปฏิเสธ</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex justify-center mt-6">
                <div class="join">
                    <button class="join-item btn">1</button>
                    <button class="join-item btn btn-active">2</button>
                    <button class="join-item btn">3</button>
                    <button class="join-item btn">4</button>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include '../includes/footer.php'; ?>
<script src="<?= APP_URL ?>/assets/js/main.js"></script>
</body>

</html>