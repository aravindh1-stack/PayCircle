<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . URL_ROOT . '/?page=login');
    exit();
}

$pageTitle = 'Members - PayCircle';
require_once APP_ROOT . '/app/templates/header.php';
?>

<div class="min-h-screen bg-gray-100">
    <!-- Mobile Header -->
    <?php require_once APP_ROOT . '/app/templates/mobile_header.php'; ?>

    <!-- Sidebar -->
    <?php require_once APP_ROOT . '/app/templates/sidebar.php'; ?>

    <!-- Main Content -->
    <main class="lg:pl-64">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Page header -->
            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="flex-1 min-w-0">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:text-3xl sm:truncate">
                        Members
                    </h2>
                </div>
                <div class="mt-4 flex md:mt-0 md:ml-4
                ">
                    <a href="<?php echo URL_ROOT; ?>/?page=members/add" class="ml-3 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Add Member
                    </a>
                </div>
            </div>

            <!-- Members List -->
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <?php if (empty($members)): ?>
                    <div class="p-6 text-center text-gray-500">
                        No members found.
                    </div>
                <?php else: ?>
                    <ul class="divide-y divide-gray-200">
                        <?php foreach ($members as $member): ?>
                            <li>
                                <a href="<?php echo URL_ROOT; ?>/?page=members/view&id=<?php echo $member['id']; ?>" class="block hover:bg-gray-50">
                                    <div class="px-4 py-4 sm:px-6">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-medium text-blue-600 truncate">
                                                <?php echo htmlspecialchars($member['name']); ?>
                                            </p>
                                            <div class="ml-2 flex-shrink-0 flex">
                                                <p class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Active
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-2 sm:flex sm:justify-between">
                                            <div class="sm:flex">
                                                <p class="flex items-center text-sm text-gray-500">
                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                                    </svg>
                                                    <?php echo htmlspecialchars($member['email'] ?? 'No email'); ?>
                                                </p>
                                                <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                                    <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd" />
                                                    </svg>
                                                    <?php echo htmlspecialchars($member['address'] ?? 'No address'); ?>
                                                </p>
                                            </div>
                                            <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                                <svg class="flex-shrink-0 mr-1.5 h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd" />
                                                </svg>
                                                <p>
                                                    Joined on <time datetime="<?php echo date('Y-m-d', strtotime($member['created_at'] ?? 'now')); ?>">
                                                        <?php echo date('M j, Y', strtotime($member['created_at'] ?? 'now')); ?>
                                                    </time>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php require_once APP_ROOT . '/app/templates/footer.php'; ?>
