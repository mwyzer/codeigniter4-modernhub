<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="/projects/<?= $project->id ?>/tasks" class="text-gray-400 hover:text-gray-600">
            <i class="ri-arrow-left-line text-xl"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900"><?= esc($task->title) ?></h2>
            <p class="text-sm text-gray-500 mt-1">in <?= esc($project->name) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Description</h3>
                <p class="text-sm text-gray-700"><?= esc($task->description ?? 'No description provided.') ?></p>
            </div>

            <!-- Comments -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-900">Comments (<?= count($comments) ?>)</h3>
                </div>
                <div class="p-6">
                    <!-- Comment Form -->
                    <form action="/tasks/<?= $task->id ?>/comments" method="POST" class="mb-6">
                        <?= csrf_field() ?>
                        <textarea name="content" rows="3" 
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm"
                                  placeholder="Add a comment..." required></textarea>
                        <button type="submit" class="mt-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                            Post Comment
                        </button>
                    </form>

                    <!-- Comments List -->
                    <?php if (!empty($comments)): ?>
                        <div class="space-y-4">
                            <?php foreach ($comments as $comment): ?>
                                <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                                    <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center text-xs font-bold text-primary-700 shrink-0">
                                        <?= strtoupper(substr($comment->full_name, 0, 1)) ?>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-medium text-gray-900"><?= esc($comment->full_name) ?></span>
                                            <span class="text-xs text-gray-400"><?= date('M d, H:i', strtotime($comment->created_at)) ?></span>
                                        </div>
                                        <p class="text-sm text-gray-700 mt-1"><?= esc($comment->content) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-sm text-gray-500 text-center py-4">No comments yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-4">Task Details</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Status</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $task->getStatusBadge() ?>">
                            <?= str_replace('_', ' ', ucfirst($task->status)) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Priority</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $task->getPriorityBadge() ?>">
                            <?= ucfirst($task->priority) ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Assigned To</span>
                        <span class="text-gray-900"><?= $task->assigned_to_name ?? 'Unassigned' ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Due Date</span>
                        <span class="<?= $task->isOverdue() ? 'text-red-600 font-medium' : 'text-gray-900' ?>">
                            <?= $task->due_date ? date('M d, Y', strtotime($task->due_date)) : '-' ?>
                            <?php if ($task->isOverdue()): ?>
                                <i class="ri-alarm-warning-line text-red-500"></i>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Created By</span>
                        <span class="text-gray-900"><?= $task->created_by_name ?? '-' ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">Created</span>
                        <span class="text-gray-900"><?= date('M d, Y', strtotime($task->created_at)) ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                <h3 class="font-semibold text-gray-900 mb-3">Actions</h3>
                <div class="space-y-2">
                    <a href="/tasks/<?= $task->id ?>/edit" class="flex items-center gap-2 w-full px-4 py-2.5 bg-primary-50 text-primary-700 rounded-lg text-sm font-medium hover:bg-primary-100 transition-colors">
                        <i class="ri-edit-line"></i> Edit Task
                    </a>
                    <form action="/tasks/<?= $task->id ?>/delete" method="POST" onsubmit="return confirm('Delete this task?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="flex items-center gap-2 w-full px-4 py-2.5 bg-red-50 text-red-700 rounded-lg text-sm font-medium hover:bg-red-100 transition-colors">
                            <i class="ri-delete-bin-line"></i> Delete Task
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
