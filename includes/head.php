<!DOCTYPE html>
<html lang="th" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= isset($title) ? $title : APP_NAME ?>
    </title>

    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/app.css?v=<?= time() ?>">
    <link rel="stylesheet" href="<?= APP_URL ?>/assets/css/style.css?v=<?= time() ?>">


    <?php if (isset($extra_head))
        echo $extra_head; ?>
</head>

<body class="<?= isset($body_class) ? $body_class : 'h-screen bg-base-200 flex flex-col overflow-hidden' ?>">