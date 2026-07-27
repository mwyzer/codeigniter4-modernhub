<?php

namespace App\Controllers;

class Projects extends BaseController
{
    public function index()
    {
        $data = $this->getPageData('Projects', 'projects');

        $projectModel = model('App\Models\ProjectModel');
        $role = $this->getCurrentRole();
        $userId = $this->getCurrentUserId();

        if ($role === 'admin') {
            $data['projects'] = $projectModel->findAll();
        } elseif ($role === 'manager') {
            $data['projects'] = $projectModel->getProjectsByUser($userId);
        } else {
            $data['projects'] = $projectModel->getProjectsByUser($userId);
        }

        return view('projects/index', $data);
    }

    public function create()
    {
        if ($this->isMember()) {
            return redirect()->back()->with('error', 'You do not have permission to create projects.');
        }

        $data = $this->getPageData('Create Project', 'projects');
        return view('projects/create', $data);
    }

    public function store()
    {
        if ($this->isMember()) {
            return redirect()->back()->with('error', 'You do not have permission to create projects.');
        }

        $rules = [
            'name'        => 'required|max_length[255]',
            'description' => 'permit_empty',
            'status'      => 'required|in_list[planning,active,on_hold,completed,cancelled]',
            'priority'    => 'required|in_list[low,medium,high,urgent]',
            'start_date'  => 'permit_empty|valid_date',
            'end_date'    => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectModel = model('App\Models\ProjectModel');
        $projectId = $projectModel->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
            'created_by'  => $this->getCurrentUserId(),
        ]);

        // Auto-add creator as manager member
        $memberModel = model('App\Models\ProjectMemberModel');
        $memberModel->insert([
            'project_id' => $projectId,
            'user_id'    => $this->getCurrentUserId(),
            'role'       => 'manager',
        ]);

        $this->logActivity('project_created', "Created project: {$this->request->getPost('name')}", $projectId);

        return redirect()->to('/projects')->with('success', 'Project created successfully.');
    }

    public function edit(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($id);

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $data = $this->getPageData('Edit Project', 'projects');
        $data['project'] = $project;

        return view('projects/edit', $data);
    }

    public function update(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($id);

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $rules = [
            'name'        => 'required|max_length[255]',
            'description' => 'permit_empty',
            'status'      => 'required|in_list[planning,active,on_hold,completed,cancelled]',
            'priority'    => 'required|in_list[low,medium,high,urgent]',
            'start_date'  => 'permit_empty|valid_date',
            'end_date'    => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $projectModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'start_date'  => $this->request->getPost('start_date'),
            'end_date'    => $this->request->getPost('end_date'),
        ]);

        $this->logActivity('project_updated', "Updated project: {$this->request->getPost('name')}", $id);

        return redirect()->to('/projects')->with('success', 'Project updated successfully.');
    }

    public function delete(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($id);

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $projectModel->delete($id);
        $this->logActivity('project_deleted', "Deleted project: {$project->name}", $id);

        return redirect()->to('/projects')->with('success', 'Project deleted successfully.');
    }

    public function show(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $taskModel    = model('App\Models\TaskModel');
        $memberModel  = model('App\Models\ProjectMemberModel');
        $activityLog  = model('App\Models\ActivityLogModel');

        $project = $projectModel->getProjectWithMembers($id);

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $data = $this->getPageData($project->name, 'projects');
        $data['project'] = $project;
        $data['tasks']   = $taskModel->getProjectTasks($id);
        $data['taskStats'] = $taskModel->getTaskStats($id);
        $data['members'] = $memberModel->getProjectMembers($id);
        $data['activities'] = $activityLog->getProjectLogs($id, 20);

        return view('projects/show', $data);
    }
}
