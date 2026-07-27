<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        $data = $this->getPageData('Dashboard', 'dashboard');

        $projectModel = model('App\Models\ProjectModel');
        $taskModel    = model('App\Models\TaskModel');
        $userModel    = model('App\Models\UserModel');
        $activityLog  = model('App\Models\ActivityLogModel');

        // Role-based data
        $role = $this->getCurrentRole();
        $userId = $this->getCurrentUserId();

        if ($role === 'admin') {
            $data['projectStats'] = $projectModel->getProjectStats();
            $data['taskStats']    = $taskModel->getTaskStats();
            $data['totalUsers']   = $userModel->getTotalUsers();
            $data['newUsers']     = $userModel->getNewUsersThisMonth();
            $data['recentProjects'] = $projectModel->getRecentProjects(5);
            $data['recentActivities'] = $activityLog->getRecentLogs(10);
        } elseif ($role === 'manager') {
            $projects = $projectModel->getProjectsByUser($userId);
            $projectIds = array_column($projects, 'id');
            
            $data['projectStats'] = [
                'total'     => count($projects),
                'active'    => count(array_filter($projects, fn($p) => $p->status === 'active')),
                'completed' => count(array_filter($projects, fn($p) => $p->status === 'completed')),
            ];
            $data['myProjects'] = $projectModel->getRecentProjects(5);
            $data['taskStats']  = $taskModel->getTaskStats();
        } else {
            $myTasks = $taskModel->getTasksByUser($userId);
            
            $data['myTasks'] = $myTasks;
            $data['taskStats'] = [
                'total' => count($myTasks),
                'todo'  => count(array_filter($myTasks, fn($t) => $t->status === 'todo')),
                'in_progress' => count(array_filter($myTasks, fn($t) => $t->status === 'in_progress')),
                'done'  => count(array_filter($myTasks, fn($t) => $t->status === 'done')),
            ];
        }

        // Upcoming deadlines (for all roles)
        $data['upcomingDeadlines'] = $taskModel->getUpcomingDeadlines(7);

        return view('dashboard/index', $data);
    }
}
