<?php
$role = session()->get('role');
$items = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'ri-dashboard-line', 'route' => '/dashboard', 'roles' => ['admin', 'manager', 'member']],
    'projects'  => ['label' => 'Projects', 'icon' => 'ri-folder-line', 'route' => '/projects', 'roles' => ['admin', 'manager', 'member']],
    'users'     => ['label' => 'Users', 'icon' => 'ri-group-line', 'route' => '/users', 'roles' => ['admin', 'manager']],
    'activity-logs' => ['label' => 'Activity Logs', 'icon' => 'ri-history-line', 'route' => '/activity-logs', 'roles' => ['admin']],
];
?>
<aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-sidebar text-white transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-transform duration-200 ease-in-out flex flex-col">
    <!-- Logo -->
    <div class="flex items-center gap-3 px-6 py-5 border-b border-indigo-800">
        <div class="w-10 h-10 bg-gradient-to-br from-primary-400 to-primary-600 rounded-xl flex items-center justify-center shadow-lg">
            <i class="ri-building-2-line text-white text-xl"></i>
        </div>
        <div>
            <h1 class="text-lg font-bold tracking-tight">ModernHub</h1>
            <p class="text-xs text-indigo-300">Project Management</p>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-4 space-y-1 overflow-y-auto">
        <?php foreach ($items as $key => $item): ?>
            <?php if (in_array($role, $item['roles'])): ?>
                <a href="<?= $item['route'] ?>" 
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all duration-200 <?= ($section === $key) ? 'bg-primary-600 text-white shadow-lg shadow-primary-600/30' : 'text-indigo-200 hover:bg-indigo-800/50 hover:text-white' ?>">
                    <i class="<?= $item['icon'] ?> text-lg"></i>
                    <span class="text-sm font-medium"><?= $item['label'] ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- User Info & Logout -->
    <div class="px-4 py-4 border-t border-indigo-800">
        <div class="flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-800/40">
            <div class="w-9 h-9 bg-primary-500 rounded-full flex items-center justify-center text-sm font-bold">
                <?= strtoupper(substr(session()->get('full_name'), 0, 1)) ?>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium truncate"><?= session()->get('full_name') ?></p>
                <p class="text-xs text-indigo-300 capitalize"><?= session()->get('role') ?></p>
            </div>
            <a href="/logout" class="text-indigo-300 hover:text-white transition-colors" title="Logout">
                <i class="ri-logout-box-r-line text-lg"></i>
            </a>
        </div>
    </div>
</aside>

<!-- Mobile overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-20 hidden lg:hidden"></div>
