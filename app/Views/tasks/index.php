<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center gap-4">
        <a href="/projects/<?= $project->id ?>" class="text-gray-400 hover:text-gray-600">
            <i class="ri-arrow-left-line text-xl"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Tasks</h2>
            <p class="text-sm text-gray-500 mt-1"><?= esc($project->name) ?></p>
        </div>
    </div>
    <a href="/projects/<?= $project->id ?>/tasks/create" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
        <i class="ri-add-line"></i> New Task
    </a>
</div>

<!-- Task Stats -->
<div class="grid grid-cols-5 gap-4 mb-6">
    <?php 
    $stats = [
        ['label' => 'All', 'value' => $taskStats['total'], 'color' => 'text-gray-900', 'bg' => 'bg-gray-50', 'filter' => 'all'],
        ['label' => 'To Do', 'value' => $taskStats['todo'], 'color' => 'text-gray-600', 'bg' => 'bg-gray-50', 'filter' => 'todo'],
        ['label' => 'In Progress', 'value' => $taskStats['in_progress'], 'color' => 'text-blue-600', 'bg' => 'bg-blue-50', 'filter' => 'in_progress'],
        ['label' => 'Review', 'value' => $taskStats['review'], 'color' => 'text-yellow-600', 'bg' => 'bg-yellow-50', 'filter' => 'review'],
        ['label' => 'Done', 'value' => $taskStats['done'], 'color' => 'text-green-600', 'bg' => 'bg-green-50', 'filter' => 'done'],
    ];
    ?>
    <?php foreach ($stats as $s): ?>
    <div class="bg-white rounded-xl border border-gray-200 p-4 text-center shadow-sm cursor-pointer hover:border-primary-300 transition-colors" onclick="filterTasks('<?= $s['filter'] ?>')">
        <p class="text-2xl font-bold <?= $s['color'] ?>"><?= $s['value'] ?></p>
        <p class="text-xs text-gray-500 mt-1"><?= $s['label'] ?></p>
    </div>
    <?php endforeach; ?>
</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm">
    <div class="p-6">
        <?php if (!empty($tasks)): ?>
            <div class="space-y-3" id="taskList">
                <?php foreach ($tasks as $task): ?>
                <div class="task-item flex items-center justify-between p-4 hover:bg-gray-50 rounded-lg transition-colors border border-gray-100" data-status="<?= $task->status ?>">
                    <div class="flex items-center gap-4">
                        <form method="POST" action="/tasks/<?= $task->id ?>/status" class="flex items-center">
                            <?= csrf_field() ?>
                            <input type="hidden" name="status" value="<?= $task->status === 'done' ? 'todo' : 'done' ?>">
                            <button type="submit" class="focus:outline-none">
                                <i class="<?= $task->getStatusIcon() ?> text-2xl <?= $task->status === 'done' ? 'text-green-500' : 'text-gray-300 hover:text-green-500' ?> transition-colors"></i>
                            </button>
                        </form>
                        <div>
                            <a href="/tasks/<?= $task->id ?>" class="text-sm font-medium text-gray-900 hover:text-primary-600 <?= $task->status === 'done' ? 'line-through text-gray-400' : '' ?>">
                                <?= esc($task->title) ?>
                            </a>
                            <div class="flex items-center gap-3 mt-1">
                                <?php if ($task->due_date): ?>
                                    <span class="text-xs <?= $task->isOverdue() ? 'text-red-500' : 'text-gray-400' ?>">
                                        <i class="ri-calendar-line"></i> <?= date('M d', strtotime($task->due_date)) ?>
                                    </span>
                                <?php endif; ?>
                                <?php if ($task->assigned_to): ?>
                                    <span class="text-xs text-gray-400"><i class="ri-user-line"></i> Assigned</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-xs px-2 py-1 rounded-full font-medium <?= $task->getPriorityBadge() ?>"><?= ucfirst($task->priority) ?></span>
                        <span class="text-xs px-2 py-1 rounded-full font-medium <?= $task->getStatusBadge() ?>"><?= str_replace('_', ' ', ucfirst($task->status)) ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="ri-task-line text-5xl text-gray-200"></i>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No Tasks Yet</h3>
                <p class="mt-1 text-sm text-gray-500">Create your first task for this project.</p>
                <a href="/projects/<?= $project->id ?>/tasks/create" class="mt-4 inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-6 py-2.5 rounded-lg text-sm font-medium transition-colors">
                    <i class="ri-add-line"></i> Create Task
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function filterTasks(status) {
    document.querySelectorAll('.task-item').forEach(item => {
        if (status === 'all' || item.dataset.status === status) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
}
</script>
<?= $this->endSection() ?>
