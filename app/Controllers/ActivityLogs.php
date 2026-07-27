<?php

namespace App\Controllers;

class ActivityLogs extends BaseController
{
    public function index()
    {
        if (!$this->isAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $data = $this->getPageData('Activity Logs', 'activity-logs');
        $data['logs'] = model('App\Models\ActivityLogModel')->getRecentLogs(50);

        return view('activity_logs/index', $data);
    }
}
