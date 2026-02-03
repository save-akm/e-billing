<?php
require_once '../includes/config.php';
?>
<!DOCTYPE html>
<html lang="th" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - E-Billing</title>

    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/login.css?v=<?= time() ?>">
</head>

<body class="min-h-screen flex items-center justify-center p-4">
    <div class="wave-bg"></div>
    <?php
    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if ($username === 'vendor' && $password === 'pass') {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = 'Vendor User';
            $_SESSION['role'] = 'vendor';
            header('Location: main.php');
            exit;
        } elseif ($username === 'sa' && $password === 'pass') {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = 'System Admin';
            $_SESSION['role'] = 'sa';
            header('Location: main.php');
            exit;
        } elseif ($username === 'admin' && $password === 'admin') {
            // Keep original admin as SA for backward compatibility
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = 'Administrator';
            $_SESSION['role'] = 'sa';
            header('Location: main.php');
            exit;
        } else {
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง (ลองใช้: vendor/pass หรือ sa/pass)';
        }
    }
    ?>

    <div class="card login-card w-full max-w-md bg-base-100">
        <div class="card-body">
            <div class="text-center mb-6">
                <h1 class="text-3xl 2xl:text-4xl font-bold"><span class="text-color-main">E-</span><span
                        class="text-blue-secondary">Billing</span></h1>
                <p class="text-sm text-base-content/60 mt-2">เข้าสู่ระบบเพื่อจัดการใบเรียกเก็บเงินห</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-error mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-control mb-4">
                    <label class="label"><span class="label-text font-medium">ชื่อผู้ใช้</span></label>
                    <input type="text" name="username" placeholder="ชื่อผู้ใช้"
                        class="input input-bordered w-full focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary"
                        required />
                </div>
                <div class="form-control mb-6">
                    <label class="label"><span class="label-text font-medium">รหัสผ่าน</span></label>
                    <input type="password" name="password" placeholder="••••••••"
                        class="input input-bordered w-full focus:outline-none focus:ring-2 focus:ring-primary/40 focus:border-primary"
                        required />
                </div>
                <button
                    class="btn bg-color-main hover:bg-blue-secondary text-white w-full text-base font-semibold tracking-wide">
                    เข้าสู่ระบบ
                </button>
            </form>
        </div>
    </div>
    <script src="../assets/js/main.js"></script>
</body>

</html>