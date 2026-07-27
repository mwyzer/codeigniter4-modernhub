<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <?php if (isset($projectStats)): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Projects</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= $projectStats['total'] ?></p>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                <i class="ri-folder-line text-2xl text-blue-600"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
            <span class="text-green-600 font-medium"><?= $projectStats['active'] ?> active</span>
            <span>·</span>
            <span><?= $projectStats['completed'] ?> completed</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($taskStats)): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Tasks</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= $taskStats['total'] ?></p>
            </div>
            <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
                <i class="ri-task-line text-2xl text-green-600"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
            <span class="text-green-600 font-medium"><?= $taskStats['done'] ?> done</span>
            <span>·</span>
            <span><?= $taskStats['in_progress'] ?> in progress</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($totalUsers)): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Users</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= $totalUsers ?></p>
            </div>
            <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center">
                <i class="ri-group-line text-2xl text-purple-600"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
            <span class="text-green-600 font-medium">+<?= $newUsers ?? 0 ?> new this month</span>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($upcomingDeadlines)): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Upcoming Deadlines</p>
                <p class="text-3xl font-bold text-gray-900 mt-1"><?= count($upcomingDeadlines) ?></p>
            </div>
            <div class="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
                <i class="ri-calendar-check-line text-2xl text-orange-600"></i>
            </div>
        </div>
        <div class="mt-3 flex items-center gap-2 text-xs text-gray-500">
            <span>Next 7 days</span>
        </div>
    </div>
    <?php endif; ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Projects -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Recent Projects</h3>
                <a href="/projects" class="text-sm text-primary-600 hover:text-primary-700 font-medium">View All</a>
            </div>
            <div class="p-6">
                <?php if (isset($recentProjects) && !empty($recentProjects)): ?>
                    <div class="space-y-4">
                        <?php foreach ($recentProjects as $project): ?>
                            <a href="/projects/<?= $project->id ?>" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary-50 rounded-lg flex items-center justify-center">
                                        <i class="ri-folder-line text-primary-600"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900"><?= esc($project->name) ?></p>
                                        <p class="text-xs text-gray-500"><?= date('M d, Y', strtotime($project->created_at)) ?></p>
                                    </div>
                                </div>
                                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $project->getStatusBadge() ?>">
                                    <?= ucfirst($project->status) ?>
                                </span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="ri-folder-open-line text-4xl text-gray-300"></i>
                        <p class="mt-2 text-sm text-gray-500">No projects yet</p>
                        <a href="/projects/create" class="mt-3 inline-flex items-center gap-1 text-sm text-primary-600 hover:text-primary-700 font-medium">
                            <i class="ri-add-line"></i> Create your first project
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Recent Activity</h3>
            </div>
            <div class="p-6">
                <?php if (isset($recentActivities) && !empty($recentActivities)): ?>
                    <div class="space-y-4">
                        <?php foreach ($recentActivities as $log): ?>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-xs font-bold text-gray-600 shrink-0">
                                    <?= strtoupper(substr($log->username ?? '?', 0, 1)) ?>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm text-gray-700"><?= esc($log->description) ?></p>
                                    <p class="text-xs text-gray-400 mt-0.5"><?= date('M d, H:i', strtotime($log->created_at)) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="ri-history-line text-4xl text-gray-300"></i>
                        <p class="mt-2 text-sm text-gray-500">No recent activity</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- My Tasks (for members) -->
<?php if (isset($myTasks) && !empty($myTasks)): ?>
<div class="mt-6">
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="font-semibold text-gray-900">My Tasks</h3>
        </div>
        <div class="p-6">
            <div class="space-y-3">
                <?php foreach ($myTasks as $task): ?>
                    <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                        <div class="flex items-center gap-3">
                            <i class="<?= $task->getStatusIcon() ?> text-lg <?= $task->status === 'done' ? 'text-green-500' : 'text-gray-400' ?>"></i>
                            <div>
                                <p class="text-sm font-medium text-gray-900"><?= esc($task->title) ?></p>
                                <p class="text-xs text-gray-500">Due: <?= $task->due_date ? date('M d', strtotime($task->due_date)) : 'No due date' ?></p>
                            </div>
                        </div>
                        <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $task->getStatusBadge() ?>">
                            <?= str_replace('_', ' ', ucfirst($task->status)) ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>
