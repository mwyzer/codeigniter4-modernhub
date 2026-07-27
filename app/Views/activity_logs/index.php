<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('content') ?>
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900">Activity Logs</h2>
    <p class="text-sm text-gray-500 mt-1">Track all system activities</p>
</div>

<div class="bg-white rounded-xl border border-gray-200 shadow-sm">
    <div class="p-6">
        <?php if (!empty($logs)): ?>
            <div class="space-y-4">
                <?php foreach ($logs as $log): ?>
                    <div class="flex items-start gap-3 p-4 hover:bg-gray-50 rounded-lg transition-colors border border-gray-100">
                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center text-sm font-bold text-gray-600 shrink-0">
                            <?= strtoupper(substr($log->full_name ?? '?', 0, 1)) ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-medium text-gray-900"><?= esc($log->full_name ?? 'System') ?></span>
                                <span class="text-xs text-gray-400"><?= date('M d, Y H:i', strtotime($log->created_at)) ?></span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600"><?= esc($log->action) ?></span>
                            </div>
                            <p class="text-sm text-gray-700"><?= esc($log->description) ?></p>
                            <?php if ($log->ip_address): ?>
                                <p class="text-xs text-gray-400 mt-1">IP: <?= esc($log->ip_address) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <i class="ri-history-line text-5xl text-gray-200"></i>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No Activity Logs</h3>
                <p class="mt-1 text-sm text-gray-500">Activities will appear here as users interact with the system.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
