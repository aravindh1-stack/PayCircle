<?php
defined('APP_ROOT') || define('APP_ROOT', dirname(__DIR__, 2));
require_once APP_ROOT . '/app/core/init.php';

$currentPage = 'settings';
?>
<?php require APP_ROOT . '/app/templates/header.php' ?>

<div class="p-6">
    <h1 class="text-2xl font-semibold text-slate-800 mb-6"><?php echo trans('settings'); ?></h1>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border border-slate-200">
        <div class="max-w-2xl">
            <h2 class="text-lg font-medium text-slate-800 mb-4">Account Settings</h2>
            
            <!-- Placeholder for settings content -->
            <div class="border-2 border-dashed border-slate-200 rounded-lg p-8 text-center text-slate-400">
                Settings content will be implemented here
            </div>
        </div>
    </div>
</div>

<?php require APP_ROOT . '/app/templates/footer.php' ?>