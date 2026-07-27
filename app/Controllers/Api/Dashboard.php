<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function stats()
    {
        $projectModel = model('App\Models\ProjectModel');
        $taskModel    = model('App\Models\TaskModel');
        $userModel    = model('App\Models\UserModel');

        $data = [
            'projects' => $projectModel->getProjectStats(),
            'tasks'    => $taskModel->getTaskStats(),
            'users'    => [
                'total'     => $userModel->getTotalUsers(),
                'new_month' => $userModel->getNewUsersThisMonth(),
            ],
            'upcoming' => $taskModel->getUpcomingDeadlines(7),
        ];

        return $this->jsonResponse($data);
    }
}
