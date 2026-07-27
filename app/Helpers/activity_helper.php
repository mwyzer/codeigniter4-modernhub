<?php

use App\Models\ActivityLogModel;

if (!function_exists('log_activity')) {
    function log_activity(array $data): bool
    {
        $logModel = model('App\Models\ActivityLogModel');
        return $logModel->logActivity($data);
    }
}
