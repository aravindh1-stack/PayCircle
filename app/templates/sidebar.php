<?php
$currentPage = $currentPage ?? ''; 
?>
<aside id="sidebar" class="bg-white h-screen w-64 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition duration-200 ease-in-out shadow-md z-50">
    <div class="p-6 text-center border-b">
        <a href="<?php echo URL_ROOT; ?>/dashboard" class="text-2xl font-bold text-primary"><?php echo trans('app_name'); ?></a>
    </div>
    <nav class="mt-6">
        <a href="<?php echo URL_ROOT; ?>/dashboard" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'dashboard') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-tachometer-alt w-6"></i><span class="ml-3"><?php echo trans('dashboard'); ?></span>
        </a>
        <a href="<?php echo URL_ROOT; ?>/members" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'members') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-users w-6"></i><span class="ml-3"><?php echo trans('members'); ?></span>
        </a>
        <a href="<?php echo URL_ROOT; ?>/payments" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'payments') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-money-bill-wave w-6"></i><span class="ml-3"><?php echo trans('payments'); ?></span>
        </a>
        <a href="<?php echo URL_ROOT; ?>/expenses" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'expenses') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-receipt w-6"></i><span class="ml-3"><?php echo trans('expenses'); ?></span>
        </a>
        <a href="<?php echo URL_ROOT; ?>/reports" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'reports') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-chart-pie w-6"></i><span class="ml-3"><?php echo trans('reports'); ?></span>
        </a>
        <a href="<?php echo URL_ROOT; ?>/settings" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100 <?php echo ($currentPage == 'settings') ? 'bg-slate-100 text-primary font-semibold' : ''; ?>">
            <i class="fas fa-cog w-6"></i><span class="ml-3"><?php echo trans('settings'); ?></span>
        </a>
        
    </nav>

    <!-- Week/Year Selector -->
    <div class="px-6 py-4 border-t border-slate-200">
        <form id="weekYearForm" method="get" class="space-y-3">
            <?php
            // Preserve all GET parameters except week and year
            $params = $_GET;
            unset($params['week'], $params['year']);
            
            // Add hidden fields for all existing GET parameters
            foreach ($params as $key => $value) {
                if (is_array($value)) {
                    foreach ($value as $v) {
                        echo '<input type="hidden" name="' . htmlspecialchars($key) . '[]" value="' . htmlspecialchars($v) . '">';
                    }
                } else {
                    echo '<input type="hidden" name="' . htmlspecialchars($key) . '" value="' . htmlspecialchars($value) . '">';
                }
            }
            ?>
            
            <!-- Week Selector -->
            <div>
                <label for="week" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('week'); ?></label>
                <select id="week" name="week" class="w-full rounded-md border-slate-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 text-sm py-2 px-3 border">
                    <?php 
                    $selectedWeek = $_SESSION['selected_week'] ?? date('W');
                    for($i = 1; $i <= 53; $i++): 
                    ?>
                        <option value="<?php echo $i; ?>" <?php echo ($i == $selectedWeek) ? 'selected' : ''; ?>>
                            <?php echo trans('week'); ?> <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <!-- Year Selector -->
            <div>
                <label for="year" class="block text-sm font-medium text-slate-700 mb-1"><?php echo trans('year'); ?></label>
                <select id="year" name="year" class="w-full rounded-md border-slate-300 shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 text-sm py-2 px-3 border">
                    <?php 
                    $currentYear = date('Y');
                    $selectedYear = $_SESSION['selected_year'] ?? $currentYear;
                    for($i = $currentYear - 1; $i <= $currentYear + 1; $i++): 
                    ?>
                        <option value="<?php echo $i; ?>" <?php echo ($i == $selectedYear) ? 'selected' : ''; ?>>
                            <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-md text-sm transition duration-150 ease-in-out">
                <?php echo trans('apply'); ?>
            </button>
        </form>
        
        <script>
        // Auto-submit form when selection changes
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('weekYearForm');
            const weekSelect = document.getElementById('week');
            const yearSelect = document.getElementById('year');
            
            // Auto-submit when either select changes
            [weekSelect, yearSelect].forEach(select => {
                select.addEventListener('change', function() {
                    form.submit();
                });
            });
        });
        </script>
    </div>
    
    <!-- Logout Button -->
    <div class="w-full border-t border-slate-200">
        <a href="<?php echo URL_ROOT; ?>/logout" class="flex items-center px-6 py-3 text-slate-700 hover:bg-slate-100">
            <i class="fas fa-sign-out-alt w-6"></i><span class="ml-3"><?php echo trans('logout'); ?></span>
        </a>
    </div>
    
    <!-- Language Selector -->
    <div class="w-full p-4 border-t border-slate-200">
        <div class="flex justify-around items-center text-sm">
            <?php 
            // Get current URL without query string
            $current_url = strtok($_SERVER['REQUEST_URI'], '?');
            // Create language links with current URL
            $en_link = $current_url . (strpos($current_url, '?') === false ? '?' : '&') . 'lang=en';
            $ta_link = $current_url . (strpos($current_url, '?') === false ? '?' : '&') . 'lang=ta';
            ?>
            <a href="<?php echo $en_link; ?>" class="<?php echo ($_SESSION['lang'] == 'en') ? 'font-bold text-primary' : 'text-slate-500'; ?>">English</a>
            <span class="text-slate-300">|</span>
            <a href="<?php echo $ta_link; ?>" class="<?php echo ($_SESSION['lang'] == 'ta') ? 'font-bold text-primary' : 'text-slate-500'; ?>">தமிழ்</a>
        </div>
    </div>
    
</aside>