<?php
// Check if user is logged in, if not redirect to login page
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . URL_ROOT . '/?page=login');
    exit();
}

$currentPage = 'dashboard';
$pageTitle = 'PayCircle - Dashboard';
require_once APP_ROOT . '/app/templates/header.php';

// Get current week and year from session (handled by session_helper.php)
$selectedWeek = getCurrentWeek();
$selectedYear = getCurrentYear();

// Update from URL parameters if provided
if (isset($_GET['week']) && is_numeric($_GET['week'])) {
    $selectedWeek = (int) $_GET['week'];
    $_SESSION['selected_week'] = $selectedWeek;
}
if (isset($_GET['year']) && is_numeric($_GET['year'])) {
    $selectedYear = (int) $_GET['year'];
    $_SESSION['selected_year'] = $selectedYear;
}

// Ensure week stays within valid range
$selectedWeek = max(1, min(53, $selectedWeek));

// Debug: Log the selected week and year
error_log("Selected Week: " . $selectedWeek . ", Year: " . $selectedYear);

// Get total active members
$totalActiveMembers = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'Active'")->fetchColumn();

// Debug: Log the active members count
error_log("Active Members: " . $totalActiveMembers);

// Get weekly collection (sum of amount_paid for the selected week/year)
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount_paid), 0) FROM payments WHERE payment_week = ? AND payment_year = ? AND status IN ('Paid', 'Partial')");
$stmt->execute([$selectedWeek, $selectedYear]);
$weeklyCollection = (float)$stmt->fetchColumn();

// Debug: Log weekly collection
error_log("Weekly Collection: " . $weeklyCollection);

// Get pending amount (sum of (amount - amount_paid) for the selected week/year)
$stmt = $pdo->prepare("SELECT COALESCE(SUM(amount - amount_paid), 0) FROM payments WHERE payment_week = ? AND payment_year = ? AND status IN ('Pending', 'Partial')");
$stmt->execute([$selectedWeek, $selectedYear]);
$weeklyPendingAmount = (float)$stmt->fetchColumn();

// Debug: Log pending amount
error_log("Pending Amount: " . $weeklyPendingAmount);

// Get count of members with pending payments for the selected week/year
$stmt = $pdo->prepare("SELECT COUNT(DISTINCT member_id) FROM payments WHERE payment_week = ? AND payment_year = ? AND status IN ('Pending', 'Partial') AND (amount - amount_paid) > 0");
$stmt->execute([$selectedWeek, $selectedYear]);
$pendingMembersCount = (int)$stmt->fetchColumn();

// Debug: Log pending members count
error_log("Pending Members Count: " . $pendingMembersCount);

// Get list of pending members for the selected week/year
$stmt = $pdo->prepare("
    SELECT m.id, m.name, m.phone, p.amount, p.amount_paid, (p.amount - p.amount_paid) as pending_amount
    FROM payments p 
    JOIN members m ON p.member_id = m.id
    WHERE p.payment_week = ? 
      AND p.payment_year = ? 
      AND p.status IN ('Pending', 'Partial')
      AND (p.amount - p.amount_paid) > 0
    ORDER BY m.name ASC
");
$stmt->execute([$selectedWeek, $selectedYear]);
$pendingMembersList = $stmt->fetchAll();

// Debug: Log pending members list
error_log("Pending Members List: " . print_r($pendingMembersList, true));

// Get recent payments (last 5, regardless of week/year)
$recentPayments = $pdo->query("
    SELECT p.amount_paid, p.payment_date, m.name as member_name, p.payment_week, p.payment_year
    FROM payments p 
    JOIN members m ON p.member_id = m.id
    WHERE p.status IN ('Paid', 'Partial') 
      AND p.amount_paid > 0
    ORDER BY p.payment_date DESC, p.created_at DESC 
    LIMIT 5
")->fetchAll();

// Debug: Log recent payments
error_log("Recent Payments: " . print_r($recentPayments, true));
?>

<div class="relative min-h-screen md:flex">
    
    <?php require_once APP_ROOT . '/app/templates/mobile_header.php'; ?>

    <?php require_once APP_ROOT . '/app/templates/sidebar.php'; ?>

    <main class="flex-1 p-6 bg-slate-100">
        
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800"><?php echo trans('dashboard'); ?></h1>
            <p class="mt-1 text-sm text-slate-600"><?php echo trans('dashboard_welcome'); ?> <?php echo trans('week') . ' ' . $selectedWeek . ', ' . $selectedYear; ?>.</p>
            
            <!-- Debug Information -->
            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded text-sm text-yellow-700">
                <h3 class="font-semibold mb-2">Debug Information:</h3>
                <p>Selected Week: <?php echo $selectedWeek; ?>, Year: <?php echo $selectedYear; ?></p>
                <p>Active Members: <?php echo $totalActiveMembers; ?></p>
                <p>Weekly Collection: <?php echo $weeklyCollection; ?></p>
                <p>Pending Amount: <?php echo $weeklyPendingAmount; ?></p>
                <p>Pending Members Count: <?php echo $pendingMembersCount; ?></p>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Active Members -->
            <div class="bg-white p-5 rounded-lg shadow-sm border border-slate-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500"><?php echo trans('active_members'); ?></p>
                        <p class="text-2xl font-bold text-slate-800"><?php echo $totalActiveMembers; ?></p>
                    </div>
                    <div class="bg-blue-100 text-blue-600 rounded-full h-12 w-12 flex items-center justify-center">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>
            
            <!-- This Week's Collection -->
            <div class="bg-white p-5 rounded-lg shadow-sm border border-slate-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500"><?php echo trans('this_week_collection'); ?></p>
                        <p class="text-2xl font-bold text-green-600"><?php echo formatCurrency($weeklyCollection); ?></p>
                    </div>
                    <div class="bg-green-100 text-green-600 rounded-full h-12 w-12 flex items-center justify-center">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
            </div>
            
            <!-- Pending This Week -->
            <div class="bg-white p-5 rounded-lg shadow-sm border border-slate-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500"><?php echo trans('pending_this_week'); ?></p>
                        <p class="text-2xl font-bold text-yellow-600"><?php echo formatCurrency($weeklyPendingAmount); ?></p>
                    </div>
                    <div class="bg-yellow-100 text-yellow-600 rounded-full h-12 w-12 flex items-center justify-center">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>
            
            <!-- Total to Collect This Week -->
            <div class="bg-white p-5 rounded-lg shadow-sm border border-slate-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total to Collect This Week</p>
                        <p class="text-2xl font-bold text-purple-600"><?php echo formatCurrency($weeklyCollection + $weeklyPendingAmount); ?></p>
                        <?php if ($pendingMembersCount > 0): ?>
                            <button class="mt-2 px-3 py-1 bg-blue-500 text-white rounded-md text-sm hover:bg-blue-600" 
                                    onclick="event.stopPropagation(); document.getElementById('openRemindersBtn').dispatchEvent(new Event('click'))">
                                <?php echo trans('send_reminders'); ?>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="bg-red-100 text-red-600 rounded-full h-12 w-12 flex items-center justify-center"><i class="fas fa-user-times"></i></div>
                </div>
            </div>
            
            <script>
            function openReminders(event) {
                document.querySelector('#remindersModal').classList.remove('hidden');
                document.querySelector('#modalOverlay').classList.replace('opacity-0', 'opacity-100');
                document.querySelector('#modalPanel').classList.replace('opacity-0', 'opacity-100');
                document.querySelector('#modalPanel').classList.replace('scale-95', 'scale-100');
            }
            </script>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white p-6 rounded-lg shadow-sm border border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800 mb-4"><?php echo trans('pending_members_list'); ?></h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <tbody class="divide-y divide-slate-200">
                            <?php if (count($pendingMembersList) > 0): ?>
                                <?php foreach ($pendingMembersList as $member): ?>
                                <tr>
                                    <td class="py-3 pr-4">
                                        <p class="font-medium text-slate-800"><?php echo htmlspecialchars($member['name']); ?></p>
                                        <p class="text-sm text-slate-500"><?php echo htmlspecialchars($member['phone']); ?></p>
                                    </td>
                                    <td class="py-3 pl-4 text-right">
                                        <p class="font-semibold text-red-600">Balance: <?php echo formatCurrency($member['amount'] - $member['amount_paid']); ?></p>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="py-10 text-center text-slate-500">
                                        <div class="text-green-500 mb-2"><i class="fas fa-check-circle fa-2x"></i></div>
                                        <p><?php echo trans('all_payments_collected'); ?></p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200">
                <h2 class="text-lg font-semibold text-slate-800 mb-4"><?php echo trans('recent_payments'); ?></h2>
                <div class="space-y-4">
                    <?php if (count($recentPayments) > 0): ?>
                        <?php foreach ($recentPayments as $payment): ?>
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-slate-800"><?php echo htmlspecialchars($payment['member_name']); ?></p>
                                <p class="text-sm text-slate-500"><?php echo formatDate($payment['payment_date']); ?></p>
                            </div>
                            <p class="font-semibold text-green-600">+<?php echo formatCurrency($payment['amount_paid']); ?></p>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-center py-10 text-slate-500"><?php echo trans('no_recent_payments'); ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="mt-6 bg-white p-6 rounded-lg shadow-sm border border-slate-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm font-medium text-slate-500"><?php echo trans('unpaid_members'); ?></p>
                        <p class="text-2xl font-bold text-red-600"><?php echo $pendingMembersCount; ?></p>
                        <?php if ($pendingMembersCount > 0): ?>
                            <button class="mt-2 px-3 py-1 bg-blue-500 text-white rounded-md text-sm hover:bg-blue-600" 
                                    onclick="event.stopPropagation(); document.getElementById('openRemindersBtn').dispatchEvent(new Event('click'))">
                                <?php echo trans('send_reminders'); ?>
                            </button>
                        <?php endif; ?>
                    </div>
                    <div class="bg-red-100 text-red-600 rounded-full h-12 w-12 flex items-center justify-center"><i class="fas fa-user-times"></i></div>
                </div>
            </div>
        </div>
        
        
        <?php if ($pendingMembersCount > 0): ?>
        <div id="remindersModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                
                <div id="modalOverlay" class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity ease-out duration-300 opacity-0" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                
                <div id="modalPanel" class="inline-block p-6 my-8 overflow-hidden text-left align-bottom bg-white rounded-lg shadow-xl transform transition-all ease-out duration-300 sm:align-middle sm:max-w-lg sm:w-full opacity-0 scale-95">
                    
                    <div class="flex items-center justify-between pb-3 border-b border-slate-200">
                        <h3 class="text-lg font-semibold leading-6 text-slate-800" id="modal-title">
                            Send Reminders (<?php echo trans('week') . ' ' . $selectedWeek; ?>)
                        </h3>
                        <button id="closeRemindersModal" type="button" class="text-slate-400 bg-transparent hover:bg-slate-200 hover:text-slate-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center">
                            <i class="fas fa-times w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="mt-4">
                        <p class="text-sm text-slate-600 mb-4">
                            List of <?php echo $pendingMembersCount; ?> members with pending payments. Click icons to contact.
                        </p>
                        <div class="max-h-72 overflow-y-auto space-y-3">
                            <?php foreach ($pendingMembersList as $member): ?>
                                <?php $pendingAmount = $member['amount'] - $member['amount_paid']; ?>
                                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg border border-slate-200">
                                    <div>
                                        <p class="font-medium text-slate-800"><?php echo htmlspecialchars($member['name']); ?></p>
                                        <p class="text-sm text-slate-500"><?php echo htmlspecialchars($member['phone']); ?></p>
                                        <p class="text-sm font-semibold text-red-600">Pending: <?php echo formatCurrency($pendingAmount); ?></p>
                                    </div>
                                    <div class="flex space-x-2 sm:space-x-3">
                                        <a href="sms:<?php echo htmlspecialchars($member['phone']); ?>" class="flex items-center justify-center w-10 h-10 bg-blue-100 text-blue-600 rounded-full hover:bg-blue-200" title="Send SMS">
                                            <i class="fas fa-comment-dots"></i>
                                        </a>
                                        <a href="https://wa.me/<?php echo htmlspecialchars(preg_replace('/[^0-9]/', '', $member['phone'])); ?>" target="_blank" class="flex items-center justify-center w-10 h-10 bg-green-100 text-green-600 rounded-full hover:bg-green-200" title="Send WhatsApp">
                                            <i class="fab fa-whatsapp"></i>
                                        </a>
                                        <a href="tel:<?php echo htmlspecialchars($member['phone']); ?>" class="flex items-center justify-center w-10 h-10 bg-gray-200 text-gray-700 rounded-full hover:bg-gray-300" title="Call">
                                            <i class="fas fa-phone"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        </main>
</div>

<?php if ($pendingMembersCount > 0): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('openRemindersBtn');
    const modal = document.getElementById('remindersModal');
    const closeBtn = document.getElementById('closeRemindersModal');
    const modalOverlay = document.getElementById('modalOverlay');
    const modalPanel = document.getElementById('modalPanel'); // Get the panel itself

    // Check if all elements exist
    if (openBtn && modal && closeBtn && modalOverlay && modalPanel) {
        
        const openModal = () => {
            // 1. Remove 'hidden' to make modal take up space
            modal.classList.remove('hidden');
            
            // 2. Use requestAnimationFrame to apply 'open' classes on the *next* frame
            // This allows the CSS transition to work properly.
            requestAnimationFrame(() => {
                modalOverlay.classList.remove('opacity-0');
                modalOverlay.classList.add('opacity-100');
                
                modalPanel.classList.remove('opacity-0', 'scale-95');
                modalPanel.classList.add('opacity-100', 'scale-100');
            });
        };

        const closeModal = () => {
            // 1. Apply 'closing' classes to start the animation
            modalOverlay.classList.remove('opacity-100');
            modalOverlay.classList.add('opacity-0');
            
            modalPanel.classList.remove('opacity-100', 'scale-100');
            modalPanel.classList.add('opacity-0', 'scale-95');

            // 2. Wait for transition to finish (300ms) before adding 'hidden'
            // This must match the duration in Tailwind (duration-300)
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300); 
        };

        // 3. Attach event listeners
        openBtn.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        modalOverlay.addEventListener('click', closeModal); // Click background to close
    }
});
</script>
<?php endif; ?>
<?php require_once APP_ROOT . '/templates/footer.php'; ?>

<script>
// Handle week/year selection changes
<div class="mb-6 flex items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800"><?php echo trans('dashboard'); ?></h1>
        <p class="mt-1 text-sm text-slate-600"><?php echo trans('dashboard_welcome'); ?> <?php echo trans('week') . ' ' . $selectedWeek . ', ' . $selectedYear; ?>.</p>
    </div>
    
    <div class="flex gap-2">
        <select id="weekSelector" class="border rounded px-2 py-1">
            <?php for ($w = 1; $w <= 52; $w++): ?>
                <option value="<?= $w ?>" <?= $w == $selectedWeek ? 'selected' : '' ?>>Week <?= $w ?></option>
            <?php endfor; ?>
        </select>
        
        <select id="yearSelector" class="border rounded px-2 py-1">
            <?php for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++): ?>
                <option value="<?= $y ?>" <?= $y == $selectedYear ? 'selected' : '' ?>><?= $y ?></option>
            <?php endfor; ?>
        </select>
    </div>
</div>

document.addEventListener('DOMContentLoaded', function() {
    const weekSelector = document.getElementById('weekSelector');
    const yearSelector = document.getElementById('yearSelector');

    function updateDashboardPeriod() {
        const params = new URLSearchParams(window.location.search);
        params.set('week', weekSelector.value);
        params.set('year', yearSelector.value);
        window.location.search = params.toString();
    }

    weekSelector.addEventListener('change', updateDashboardPeriod);
    yearSelector.addEventListener('change', updateDashboardPeriod);
});
</script>