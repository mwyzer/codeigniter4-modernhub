<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="/projects/<?= $project->id ?>/tasks" class="text-gray-400 hover:text-gray-600">
            <i class="ri-arrow-left-line text-xl"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Edit Task</h2>
            <p class="text-sm text-gray-500 mt-1">in <?= esc($project->name) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-8">
        <form action="/tasks/<?= $task->id ?>/update" method="POST">
            <?= csrf_field() ?>
            
            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Task Title</label>
                    <input type="text" id="title" name="title" value="<?= old('title', $task->title) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm" required>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="4"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm"><?= old('description', $task->description) ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1.5">Status</label>
                        <select id="status" name="status"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm">
                            <?php $statuses = ['todo', 'in_progress', 'review', 'done']; ?>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= ($task->status === $s) ? 'selected' : '' ?>><?= str_replace('_', ' ', ucfirst($s)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-gray-700 mb-1.5">Priority</label>
                        <select id="priority" name="priority"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm">
                            <?php $priorities = ['low', 'medium', 'high', 'urgent']; ?>
                            <?php foreach ($priorities as $p): ?>
                                <option value="<?= $p ?>" <?= ($task->priority === $p) ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-medium text-gray-700 mb-1.5">Assign To</label>
                        <select id="assigned_to" name="assigned_to"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm">
                            <option value="">Unassigned</option>
                            <?php foreach ($members as $member): ?>
                                <option value="<?= $member->user_id ?>" <?= ($task->assigned_to == $member->user_id) ? 'selected' : '' ?>><?= esc($member->full_name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1.5">Due Date</label>
                    <input type="date" id="due_date" name="due_date" value="<?= old('due_date', $task->due_date) ?>"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm">
                </div>

                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                    <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-6 rounded-lg transition-colors text-sm">Update Task</button>
                    <a href="/projects/<?= $project->id ?>/tasks" class="text-gray-500 hover:text-gray-700 font-medium py-2.5 px-4 rounded-lg text-sm">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
