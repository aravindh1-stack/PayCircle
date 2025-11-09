<?php require_once APP_ROOT . '/app/templates/header.php'; ?>

<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="text-center">
        <h1 class="text-6xl font-bold text-gray-800 mb-4">404</h1>
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Page Not Found</h2>
        <p class="text-gray-600 mb-6">The page you are looking for doesn't exist or has been moved.</p>
        <a href="<?php echo URL_ROOT; ?>" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition-colors">
            Go to Home
        </a>
    </div>
</div>

<?php require_once APP_ROOT . '/app/templates/footer.php'; ?>
