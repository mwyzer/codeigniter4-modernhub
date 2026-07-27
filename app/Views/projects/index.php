<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Projects</h2>
        <p class="text-sm text-gray-500 mt-1">Manage your projects and track progress</p>
    </div>
    <?php if (session()->get('role') !== 'member'): ?>
    <a href="/projects/create" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm">
        <i class="ri-add-line"></i>
        New Project
    </a>
    <?php endif; ?>
</div>

<?php if (!empty($projects)): ?>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    <?php foreach ($projects as $project): ?>
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
        <div class="p-6">
            <div class="flex items-start justify-between mb-3">
                <div class="w-12 h-12 bg-gradient-to-br from-primary-100 to-primary-50 rounded-xl flex items-center justify-center">
                    <i class="ri-folder-line text-xl text-primary-600"></i>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $project->getStatusBadge() ?>">
                    <?= str_replace('_', ' ', ucfirst($project->status)) ?>
                </span>
            </div>
            
            <h3 class="text-lg font-semibold text-gray-900 mb-1"><?= esc($project->name) ?></h3>
            <p class="text-sm text-gray-500 line-clamp-2"><?= esc($project->description ?? 'No description') ?></p>
            
            <div class="mt-4 flex items-center gap-4 text-xs text-gray-500">
                <span class="flex items-center gap-1">
                    <i class="ri-group-line"></i>
                    <?= $project->member_count ?? 0 ?> members
                </span>
                <span class="flex items-center gap-1">
                    <i class="ri-task-line"></i>
                    <?= $project->task_count ?? 0 ?> tasks
                </span>
            </div>

            <!-- Progress Bar -->
            <div class="mt-4">
                <div class="flex items-center justify-between text-xs text-gray-500 mb-1">
                    <span>Progress</span>
                    <span class="font-medium"><?= $project->getProgress() ?>%</span>
                </div>
                <div class="w-full bg-gray-100 rounded-full h-2">
                    <div class="bg-primary-500 h-2 rounded-full transition-all" style="width: <?= $project->getProgress() ?>%"></div>
                </div>
            </div>
        </div>
        
        <div class="px-6 py-3 border-t border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs text-gray-500">
                <i class="ri-calendar-line"></i>
                <?= $project->start_date ? date('M d', strtotime($project->start_date)) : 'No date' ?>
            </div>
            <div class="flex items-center gap-2">
                <a href="/projects/<?= $project->id ?>" class="text-xs text-primary-600 hover:text-primary-700 font-medium">View Details</a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-12 text-center">
    <i class="ri-folder-open-line text-6xl text-gray-200"></i>
    <h3 class="mt-4 text-lg font-semibold text-gray-900">No Projects Yet</h3>
    <p class="mt-1 text-sm text-gray-500">Get started by creating your first project.</p>
    <?php if (session()->get('role') !== 'member'): ?>
    <a href="/projects/create" class="mt-4 inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
        <i class="ri-add-line"></i>
        Create Project
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
