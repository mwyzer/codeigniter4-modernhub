<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="max-w-4xl mx-auto">
    <div class="flex items-center gap-4 mb-6">
        <a href="/projects/<?= $project->id ?>" class="text-gray-400 hover:text-gray-600">
            <i class="ri-arrow-left-line text-xl"></i>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Project Members</h2>
            <p class="text-sm text-gray-500 mt-1"><?= esc($project->name) ?></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Current Members -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Current Members (<?= count($members) ?>)</h3>
            </div>
            <div class="p-6">
                <?php if (!empty($members)): ?>
                    <div class="space-y-3">
                        <?php foreach ($members as $member): ?>
                            <div class="flex items-center justify-between p-3 hover:bg-gray-50 rounded-lg transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-sm font-bold text-primary-700">
                                        <?= strtoupper(substr($member->full_name, 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900"><?= esc($member->full_name) ?></p>
                                        <p class="text-xs text-gray-500"><?= esc($member->email) ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $member->role === 'manager' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' ?>">
                                        <?= ucfirst($member->role) ?>
                                    </span>
                                    <form action="/projects/<?= $project->id ?>/members/remove/<?= $member->id ?>" method="POST" onsubmit="return confirm('Remove this member?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="text-red-400 hover:text-red-600 p-1">
                                            <i class="ri-close-line"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-sm text-gray-500 text-center py-4">No members yet</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Add Member -->
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-900">Add Member</h3>
            </div>
            <div class="p-6">
                <form action="/projects/<?= $project->id ?>/members/add" method="POST">
                    <?= csrf_field() ?>
                    <div class="space-y-4">
                        <div>
                            <label for="user_id" class="block text-sm font-medium text-gray-700 mb-1.5">Select User</label>
                            <select id="user_id" name="user_id" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none text-sm">
                                <option value="">Choose a user...</option>
                                <?php if (isset($availableUsers)): ?>
                                    <?php foreach ($availableUsers as $u): ?>
                                        <option value="<?= $u->id ?>"><?= esc($u->full_name) ?> (<?= esc($u->email) ?>)</option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700 mb-1.5">Role in Project</label>
                            <select id="role" name="role" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 outline-none text-sm">
                                <option value="member">Member</option>
                                <option value="manager">Manager</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-4 rounded-lg transition-colors text-sm">
                            Add Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
