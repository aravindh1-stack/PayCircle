<?php
$currentPage = 'expenses';
$pageTitle = trans('app_name') . ' - ' . trans('expenses');
require_once APP_ROOT . '/templates/header.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        try {
            if ($_POST['action'] === 'add' && !empty($_POST['title']) && !empty($_POST['amount']) && !empty($_POST['group_id'])) {
                $stmt = $pdo->prepare("INSERT INTO expenses (group_id, title, description, amount, expense_date) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([
                    $_POST['group_id'],
                    $_POST['title'],
                    $_POST['description'] ?? '',
                    $_POST['amount'],
                    $_POST['expense_date'] ?? date('Y-m-d')
                ]);
                
                // Redirect to prevent form resubmission
                header('Location: ' . URL_ROOT . '/expenses?success=expense_added');
                exit();
            } elseif ($_POST['action'] === 'edit' && !empty($_POST['id']) && !empty($_POST['title']) && !empty($_POST['amount']) && !empty($_POST['group_id'])) {
                $stmt = $pdo->prepare("UPDATE expenses SET group_id = ?, title = ?, description = ?, amount = ?, expense_date = ? WHERE id = ?");
                $stmt->execute([
                    $_POST['group_id'],
                    $_POST['title'],
                    $_POST['description'] ?? '',
                    $_POST['amount'],
                    $_POST['expense_date'],
                    $_POST['id']
                ]);
                
                // Redirect to prevent form resubmission
                header('Location: ' . URL_ROOT . '/expenses?success=expense_updated');
                exit();
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}

// Handle delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM expenses WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        
        // Redirect to prevent refresh from deleting again
        header('Location: ' . URL_ROOT . '/expenses?success=expense_deleted');
        exit();
    } catch (PDOException $e) {
        $error = "Error deleting expense: " . $e->getMessage();
    }
}

// Fetch expenses with group names
try {
    $expenses = $pdo->query("SELECT e.*, g.group_name FROM expenses e JOIN `groups` g ON e.group_id = g.id ORDER BY e.expense_date DESC")->fetchAll();
    $groups = $pdo->query("SELECT id, group_name FROM `groups` ORDER BY group_name ASC")->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching data: " . $e->getMessage();
    $expenses = [];
    $groups = [];
}

// Display success message if any
if (isset($_GET['success'])) {
    $successMessages = [
        'expense_added' => 'Expense added successfully!',
        'expense_updated' => 'Expense updated successfully!',
        'expense_deleted' => 'Expense deleted successfully!'
    ];
    $success = $successMessages[$_GET['success']] ?? 'Action completed successfully!';
}
?>

<?php if (isset($error)): ?>
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p><?php echo $error; ?></p>
    </div>
<?php endif; ?>

<?php if (isset($success)): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
        <p><?php echo $success; ?></p>
    </div>
<?php endif; ?>

<div class="relative min-h-screen md:flex">
    <?php require_once APP_ROOT . '/templates/mobile_header.php'; ?>
    <?php require_once APP_ROOT . '/templates/sidebar.php'; ?>

    <main class="flex-1 p-4 sm:p-6 bg-slate-100">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div>
                <h1 class="text-2xl font-bold text-slate-800"><?php echo trans('expense_management'); ?></h1>
                <p class="mt-1 text-sm text-slate-600"><?php echo trans('expense_management_desc'); ?></p>
            </div>
            <button onclick="openAddExpenseModal()" class="mt-4 md:mt-0 w-full md:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-primary px-4 py-2.5 text-sm font-medium text-white hover:bg-primary/90 transition-colors">
                <i class="fas fa-plus"></i> <span><?php echo trans('add_expense'); ?></span>
            </button>
        </div>

        <!-- Desktop Table -->
        <div class="bg-white rounded-lg border overflow-hidden hidden md:block">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('date'); ?></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('group'); ?></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('title'); ?></th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('description'); ?></th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('amount'); ?></th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"><?php echo trans('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php if (!empty($expenses)): ?>
                            <?php foreach ($expenses as $expense): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"><?php echo htmlspecialchars($expense['group_name']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo htmlspecialchars($expense['title']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo !empty($expense['description']) ? htmlspecialchars($expense['description']) : '-'; ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium text-red-600"><?php echo formatCurrency($expense['amount']); ?></td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <button onclick='openEditExpenseModal(<?php echo json_encode($expense); ?>)' class="text-primary hover:text-primary/80 mr-3">
                                        <i class="fas fa-edit"></i> <?php echo trans('edit'); ?>
                                    </button>
                                    <button onclick='openDeleteExpenseModal(<?php echo $expense["id"]; ?>, "<?php echo htmlspecialchars(addslashes($expense["title"])); ?>")' class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash-alt"></i> <?php echo trans('delete'); ?>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                                    <?php echo trans('no_expenses_found'); ?> 
                                    <a href="#" onclick="openAddExpenseModal()" class="text-primary hover:underline"><?php echo trans('add_one'); ?></a> 
                                    <?php echo trans('to_get_started'); ?>.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile List -->
        <div class="bg-white rounded-lg border overflow-hidden md:hidden">
            <?php if (!empty($expenses)): ?>
                <?php foreach ($expenses as $expense): ?>
                <div class="p-4 border-b">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="font-semibold text-slate-800"><?php echo htmlspecialchars($expense['title']); ?></p>
                            <p class="text-sm text-slate-500 mt-1"><?php echo htmlspecialchars($expense['group_name']); ?></p>
                            <p class="text-sm text-slate-500"><?php echo date('M d, Y', strtotime($expense['expense_date'])); ?></p>
                            <?php if (!empty($expense['description'])): ?>
                                <p class="text-sm text-slate-500 mt-1"><?php echo htmlspecialchars($expense['description']); ?></p>
                            <?php endif; ?>
                        </div>
                        <div class="flex flex-col items-end">
                            <p class="text-sm font-medium text-red-600 mb-2"><?php echo formatCurrency($expense['amount']); ?></p>
                            <div class="flex">
                                <button onclick='openEditExpenseModal(<?php echo json_encode($expense); ?>)' class="text-primary p-2">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick='openDeleteExpenseModal(<?php echo $expense["id"]; ?>, "<?php echo htmlspecialchars(addslashes($expense["title"])); ?>")' class="text-red-600 p-2">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="p-4 text-center py-10 text-slate-500">
                    <?php echo trans('no_expenses_found'); ?> 
                    <a href="#" onclick="openAddExpenseModal()" class="text-primary hover:underline"><?php echo trans('add_one'); ?></a> 
                    <?php echo trans('to_get_started'); ?>.
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Add/Edit Expense Modal -->
<div id="expenseModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-slate-800" id="expenseModalTitle"><?php echo trans('add_expense'); ?></h3>
                <button onclick="closeExpenseModal()" class="text-slate-400 hover:text-slate-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="expenseForm" action="" method="POST">
                <input type="hidden" name="action" id="expenseAction" value="add">
                <input type="hidden" name="id" id="expenseId">
                
                <div class="mb-4">
                    <label for="group_id" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('group'); ?> *</label>
                    <select name="group_id" id="group_id" class="w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required>
                        <option value=""><?php echo trans('select_group'); ?></option>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?php echo $group['id']; ?>"><?php echo htmlspecialchars($group['group_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('title'); ?> *</label>
                    <input type="text" name="title" id="title" class="w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('description'); ?></label>
                    <textarea name="description" id="description" rows="3" class="w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"></textarea>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="amount" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('amount'); ?> *</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-slate-500 sm:text-sm">₹</span>
                            </div>
                            <input type="number" name="amount" id="amount" step="0.01" min="0" class="pl-7 block w-full border border-slate-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required>
                        </div>
                    </div>
                    <div>
                        <label for="expense_date" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('date'); ?> *</label>
                        <input type="date" name="expense_date" id="expense_date" class="w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" required>
                    </div>
                </div>
                
                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeExpenseModal()" class="px-4 py-2 border border-slate-300 rounded-md text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <?php echo trans('cancel'); ?>
                    </button>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                        <?php echo trans('save'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteExpenseModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg w-full max-w-md mx-4">
        <div class="p-6">
            <div class="flex flex-col items-center">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation text-red-600"></i>
                </div>
                <h3 class="mt-3 text-lg font-medium text-slate-900"><?php echo trans('delete_expense'); ?></h3>
                <div class="mt-2 text-sm text-slate-500 text-center">
                    <p><?php echo trans('confirm_delete_expense'); ?>: <span id="expenseToDelete" class="font-semibold"></span>?</p>
                    <p class="mt-2 text-red-600"><?php echo trans('this_action_cannot_be_undone'); ?>.</p>
                </div>
            </div>
            <div class="mt-5 sm:mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 border border-slate-300 rounded-md text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary">
                    <?php echo trans('cancel'); ?>
                </button>
                <a href="#" id="confirmDeleteBtn" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                    <?php echo trans('delete'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Open Add Expense Modal
function openAddExpenseModal() {
    document.getElementById('expenseModalTitle').textContent = '<?php echo trans('add_expense'); ?>';
    document.getElementById('expenseForm').reset();
    document.getElementById('expenseAction').value = 'add';
    document.getElementById('expenseId').value = '';
    document.getElementById('expense_date').valueAsDate = new Date();
    document.getElementById('expenseModal').classList.remove('hidden');
}

// Open Edit Expense Modal
function openEditExpenseModal(expense) {
    document.getElementById('expenseModalTitle').textContent = '<?php echo trans('edit_expense'); ?>';
    document.getElementById('expenseForm').reset();
    document.getElementById('expenseAction').value = 'edit';
    document.getElementById('expenseId').value = expense.id;
    document.getElementById('group_id').value = expense.group_id;
    document.getElementById('title').value = expense.title;
    document.getElementById('description').value = expense.description || '';
    document.getElementById('amount').value = parseFloat(expense.amount).toFixed(2);
    document.getElementById('expense_date').value = expense.expense_date;
    document.getElementById('expenseModal').classList.remove('hidden');
}

// Close Expense Modal
function closeExpenseModal() {
    document.getElementById('expenseModal').classList.add('hidden');
}

// Open Delete Confirmation Modal
function openDeleteExpenseModal(id, title) {
    document.getElementById('expenseToDelete').textContent = title;
    document.getElementById('confirmDeleteBtn').href = '?delete=' + id;
    document.getElementById('deleteExpenseModal').classList.remove('hidden');
}

// Close Delete Modal
function closeDeleteModal() {
    document.getElementById('deleteExpenseModal').classList.add('hidden');
}

// Close modals when clicking outside
window.onclick = function(event) {
    const expenseModal = document.getElementById('expenseModal');
    const deleteModal = document.getElementById('deleteExpenseModal');
    
    if (event.target === expenseModal) {
        closeExpenseModal();
    }
    if (event.target === deleteModal) {
        closeDeleteModal();
    }
}

// Close modals with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeExpenseModal();
        closeDeleteModal();
    }
});
</script>

<?php require_once APP_ROOT . '/templates/footer.php'; ?>