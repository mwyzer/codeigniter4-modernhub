<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Users</h2>
        <p class="text-sm text-gray-500 mt-1">Manage system users and roles</p>
    </div>
    <a href="/users/create" class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2.5 rounded-lg text-sm font-medium transition-colors">
        <i class="ri-add-line"></i> New User
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">User</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-left px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Joined</th>
                    <th class="text-right px-6 py-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach ($users as $u): ?>
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center text-sm font-bold text-primary-700">
                                <?= strtoupper(substr($u->full_name, 0, 1)) ?>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900"><?= esc($u->full_name) ?></p>
                                <p class="text-xs text-gray-500"><?= esc($u->email) ?></p>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium <?= $u->getRoleBadge() ?>">
                            <?= $u->getRoleLabel() ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($u->is_active): ?>
                            <span class="inline-flex items-center gap-1 text-xs text-green-600">
                                <i class="ri-checkbox-circle-fill text-green-500"></i> Active
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 text-xs text-red-600">
                                <i class="ri-close-circle-fill text-red-500"></i> Inactive
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500"><?= date('M d, Y', strtotime($u->created_at)) ?></td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="/users/<?= $u->id ?>/edit" class="text-sm text-primary-600 hover:text-primary-700 font-medium">Edit</a>
                            <?php if ($u->id !== session()->get('user_id')): ?>
                            <form action="/users/<?= $u->id ?>/delete" method="POST" onsubmit="return confirm('Delete this user?')" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium">Delete</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
