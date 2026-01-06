<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $pageTitle ?? APP_NAME ?></title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= asset('images/favicon.ico') ?>">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Fonts - Nunito -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset('css/style.css') ?>" rel="stylesheet">

    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>

<body class="<?= isset($bodyClass) ? $bodyClass : '' ?>">

    <?php if (Auth::check()): ?>
        <!-- Authenticated Layout -->
        <div class="wrapper">
            <!-- Sidebar -->
            <?php
            $role = Auth::role();
            require __DIR__ . "/sidebar_{$role}.php";
            ?>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Top Navbar -->
                <?php require __DIR__ . '/navbar.php'; ?>

                <!-- Page Content -->
                <main class="content-wrapper">
                    <!-- Flash Messages -->
                    <?php if ($flash = getFlash()): ?>
                        <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : $flash['type'] ?> alert-dismissible fade show" role="alert">
                            <?= e($flash['message']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Breadcrumb -->
                    <?php if (isset($breadcrumb)): ?>
                        <nav aria-label="breadcrumb" class="mb-3">
                            <ol class="breadcrumb">
                                <?php foreach ($breadcrumb as $item): ?>
                                    <?php if (isset($item['url'])): ?>
                                        <li class="breadcrumb-item"><a href="<?= $item['url'] ?>"><?= e($item['title']) ?></a></li>
                                    <?php else: ?>
                                        <li class="breadcrumb-item active" aria-current="page"><?= e($item['title']) ?></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ol>
                        </nav>
                    <?php endif; ?>

                    <!-- Page Title -->
                    <?php if (isset($pageTitle)): ?>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="h3 mb-0"><?= e($pageTitle) ?></h1>
                            <?php if (isset($pageActions)): ?>
                                <div class="page-actions">
                                    <?= $pageActions ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!-- Main Content -->
                    <?= $content ?>
                </main>

                <!-- Footer -->
                <?php require __DIR__ . '/footer.php'; ?>
            </div>
        </div>
    <?php else: ?>
        <!-- Guest Layout -->
        <?= $content ?>
    <?php endif; ?>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery (optional, for convenience) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Custom JS -->
    <script src="<?= asset('js/app.js') ?>"></script>

    <?php if (isset($extraJs)): ?>
        <?= $extraJs ?>
    <?php endif; ?>
</body>

</html>