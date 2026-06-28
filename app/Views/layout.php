<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absolute Locating</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    
    <?php require __DIR__ . '/components/navbar.php'; ?>

    <main id="app-root">
        <?php 
            if (isset($content)) { 
                echo $content; 
            } 
        ?>
    </main>

    <?php require __DIR__ . '/components/call_section.php'; ?>
    <?php require __DIR__ . '/components/footer_links.php'; ?>
    <?php require __DIR__ . '/components/footer_bottom.php'; ?>

    <!-- Bootstrap Bundle JS -->
    <script src="/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
    <!-- App Router -->
    <script src="/js/router.js"></script>
</body>
</html>
