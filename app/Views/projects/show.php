<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<!-- Project Header -->
<div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
    <div class="flex items-start justify-between mb-4">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <a href="/projects" class="text-gray-400 hover:text-gray-600">
                    <i class="ri-arrow-left-line"></i>
                </a>
                <h2 class="text-2xl font-bold text-gray-900"><?= esc($project->name) ?></h2>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $project->getStatusBadge() ?>">
                    <?= str_replace('_', ' ', ucfirst($project->status)) ?>
                </span>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $project->getPriorityBadge() ?>">
                    <?= ucfirst($project->priority) ?>
                </span>
            </div>
            <p class="text-gray-500"><?= esc($project->description ?? 'No description') ?></p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/projects/<?= $project->id ?>/edit" class="text-sm text-primary-600 hover:text-primary-700 font-medium px-3 py-2 rounded-lg hover:bg-primary-50 transition-colors">
                <i class="ri-edit-line"></i> Edit
            </a>
        </div>
    </div>

    <!-- Project Stats -->
    <div class="grid grid-cols-4 gap-4 pt-4 border-t border-gray-100">
        <div class="text-center">
            <p class="text-2xl font-bold text-gray-900"><?= $taskStats['total'] ?></p>
            <p class="text-xs text-gray-500">Total Tasks</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-blue-600"><?= $taskStats['todo'] ?></p>
            <p class="text-xs text-gray-500">To Do</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-yellow-600"><?= $taskStats['in_progress'] ?></p>
            <p class="text-xs text-gray-500">In Progress</p>
        </div>
        <div class="text-center">
            <p class="text-2xl font-bold text-green-600"><?= $taskStats['done'] ?></p>
            <p class="text-xs text-gray-500">Done</p>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Tasks Section -->
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Tasks</h3>
                <a href="/projects/<?= $project->id ?>/tasks/create" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                    <i class="ri-add-line"></i> Add Task
                </a>
            </div>
            <div class="p-6">
                <?php if (!empty($tasks)): ?>
                    <div class="space-y-3">
                        <?php foreach ($tasks as $task): ?>
                            <a href="/tasks/<?= $task->id ?>" class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors border border-gray-100">
                                <div class="flex items-center gap-3">
                                    <i class="<?= $task->getStatusIcon() ?> text-lg <?= $task->status === 'done' ? 'text-green-500' : 'text-gray-400' ?>"></i>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900"><?= esc($task->title) ?></p>
                                        <p class="text-xs text-gray-500">
                                            <?php if ($task->due_date): ?>
                                                Due: <?= date('M d, Y', strtotime($task->due_date)) ?>
                                            <?php else: ?>
                                                No due date
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs px-2 py-1 rounded-full font-medium <?= $task->getStatusBadge() ?>">
                                        <?= str_replace('_', ' ', ucfirst($task->status)) ?>
                                    </span>
                                    <span class="text-xs px-2 py-1 rounded-full font-medium <?= $task->getPriorityBadge() ?>">
                                        <?= ucfirst($task->priority) ?>
                                    </span>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-8">
                        <i class="ri-task-line text-4xl text-gray-300"></i>
                        <p class="mt-2 text-sm text-gray-500">No tasks yet</p>
                        <a href="/projects/<?= $project->id ?>/tasks/create" class="mt-3 inline-flex items-center gap-1 text-sm text-primary-600 font-medium">
                            <i class="ri-add-line"></i> Create first task
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Activity</h3>
            </div>
            <div class="p-6">
                <?php if (!empty($activities)): ?>
                    <div class="space-y-4">
                        <?php foreach ($activities as $log): ?>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-xs font-bold text-gray-600 shrink-0">
                                    <?= strtoupper(substr($log->username ?? '?', 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-700"><?= esc($log->description) ?></p>
                                    <p class="text-xs text-gray-400 mt-0.5"><?= date('M d, H:i', strtotime($log->created_at)) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 text-center py-4">No activity yet</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Members Sidebar -->
    <div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-900">Members (<?= count($members) ?>)</h3>
                <a href="/projects/<?= $project->id ?>/members" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Manage</a>
            </div>
            <div class="p-6">
                <?php if (!empty($members)): ?>
                    <div class="space-y-3">
                        <?php foreach ($members as $member): ?>
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-primary-100 rounded-full flex items-center justify-center text-xs font-bold text-primary-700 shrink-0">
                                    <?= strtoupper(substr($member->full_name, 0, 1)) ?>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate"><?= esc($member->full_name) ?></p>
                                    <p class="text-xs text-gray-500 capitalize"><?= $member->role ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Project Info -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm mt-6 p-6">
            <h3 class="font-semibold text-gray-900 mb-4">Project Info</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Created</span>
                    <span class="text-gray-900"><?= date('M d, Y', strtotime($project->created_at)) ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Start Date</span>
                    <span class="text-gray-900"><?= $project->start_date ?: '-' ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">End Date</span>
                    <span class="text-gray-900"><?= $project->end_date ?: '-' ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
