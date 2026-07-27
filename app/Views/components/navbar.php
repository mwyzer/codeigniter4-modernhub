<header class="bg-white border-b border-gray-200 px-6 py-3">
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <!-- Mobile toggle -->
            <button id="sidebarToggle" class="lg:hidden text-gray-500 hover:text-gray-700">
                <i class="ri-menu-line text-2xl"></i>
            </button>
            
            <!-- Page title area -->
            <div>
                <h2 class="text-lg font-semibold text-gray-800"><?= $pageTitle ?? 'Dashboard' ?></h2>
            </div>
        </div>
        
        <div class="flex items-center gap-4">
            <!-- Quick actions -->
            <?php if (session()->get('role') !== 'member'): ?>
                <a href="/projects/create" class="hidden sm:inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                    <i class="ri-add-line"></i>
                    New Project
                </a>
            <?php endif; ?>
            
            <!-- Profile dropdown -->
            <div class="relative">
                <div class="flex items-center gap-3 cursor-pointer" onclick="this.nextElementSibling.classList.toggle('hidden')">
                    <div class="w-8 h-8 bg-primary-500 rounded-full flex items-center justify-center text-white text-sm font-bold">
                        <?= strtoupper(substr(session()->get('full_name'), 0, 1)) ?>
                    </div>
                    <span class="hidden sm:block text-sm font-medium text-gray-700"><?= session()->get('full_name') ?></span>
                    <i class="ri-arrow-down-s-line text-gray-400"></i>
                </div>
                <div class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-200 py-1 z-50">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-sm font-medium text-gray-900"><?= session()->get('full_name') ?></p>
                        <p class="text-xs text-gray-500 capitalize"><?= session()->get('role') ?></p>
                    </div>
                    <a href="/logout" class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors">
                        <i class="ri-logout-box-r-line"></i>
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>
