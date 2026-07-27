<?php

namespace App\Controllers;

class Tasks extends BaseController
{
    public function index(int $projectId)
    {
        $projectModel = model('App\Models\ProjectModel');
        $taskModel    = model('App\Models\TaskModel');

        $project = $projectModel->find($projectId);
        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $data = $this->getPageData('Tasks - ' . $project->name, 'tasks');
        $data['project'] = $project;
        $data['tasks']   = $taskModel->getProjectTasks($projectId);
        $data['taskStats'] = $taskModel->getTaskStats($projectId);

        return view('tasks/index', $data);
    }

    public function create(int $projectId)
    {
        $projectModel = model('App\Models\ProjectModel');
        $memberModel  = model('App\Models\ProjectMemberModel');

        $project = $projectModel->find($projectId);
        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $data = $this->getPageData('Create Task', 'tasks');
        $data['project'] = $project;
        $data['members'] = $memberModel->getProjectMembers($projectId);

        return view('tasks/create', $data);
    }

    public function store(int $projectId)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($projectId);

        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $rules = [
            'title'       => 'required|max_length[255]',
            'description' => 'permit_empty',
            'priority'    => 'required|in_list[low,medium,high,urgent]',
            'assigned_to' => 'permit_empty|numeric',
            'due_date'    => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $taskModel = model('App\Models\TaskModel');
        $taskId = $taskModel->insert([
            'project_id'  => $projectId,
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'priority'    => $this->request->getPost('priority'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'due_date'    => $this->request->getPost('due_date'),
            'created_by'  => $this->getCurrentUserId(),
            'status'      => 'todo',
        ]);

        $this->logActivity('task_created', "Created task: {$this->request->getPost('title')}", $projectId, $taskId);

        return redirect()->to("/projects/{$projectId}/tasks")->with('success', 'Task created successfully.');
    }

    public function edit(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return redirect()->to('/projects')->with('error', 'Task not found.');
        }

        $memberModel = model('App\Models\ProjectMemberModel');

        $data = $this->getPageData('Edit Task', 'tasks');
        $data['task'] = $task;
        $data['project'] = model('App\Models\ProjectModel')->find($task->project_id);
        $data['members'] = $memberModel->getProjectMembers($task->project_id);

        return view('tasks/edit', $data);
    }

    public function update(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return redirect()->to('/projects')->with('error', 'Task not found.');
        }

        $rules = [
            'title'       => 'required|max_length[255]',
            'description' => 'permit_empty',
            'status'      => 'required|in_list[todo,in_progress,review,done]',
            'priority'    => 'required|in_list[low,medium,high,urgent]',
            'assigned_to' => 'permit_empty|numeric',
            'due_date'    => 'permit_empty|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'due_date'    => $this->request->getPost('due_date'),
        ];

        // Set completed_at if status is done
        if ($this->request->getPost('status') === 'done' && $task->status !== 'done') {
            $updateData['completed_at'] = date('Y-m-d H:i:s');
        } elseif ($this->request->getPost('status') !== 'done') {
            $updateData['completed_at'] = null;
        }

        $taskModel->update($id, $updateData);
        $this->logActivity('task_updated', "Updated task: {$task->title}", $task->project_id, $id);

        return redirect()->to("/projects/{$task->project_id}/tasks")->with('success', 'Task updated successfully.');
    }

    public function delete(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return redirect()->to('/projects')->with('error', 'Task not found.');
        }

        $projectId = $task->project_id;
        $taskModel->delete($id);

        $this->logActivity('task_deleted', "Deleted task: {$task->title}", $projectId, $id);

        return redirect()->to("/projects/{$projectId}/tasks")->with('success', 'Task deleted successfully.');
    }

    public function show(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $commentModel = model('App\Models\TaskCommentModel');

        $task = $taskModel->getTaskWithRelations($id);

        if (!$task) {
            return redirect()->to('/projects')->with('error', 'Task not found.');
        }

        $data = $this->getPageData($task->title, 'tasks');
        $data['task'] = $task;
        $data['project'] = model('App\Models\ProjectModel')->find($task->project_id);
        $data['comments'] = $commentModel->getTaskComments($id);

        return view('tasks/show', $data);
    }

    public function updateStatus(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return $this->jsonResponse(['error' => 'Task not found'], 404);
        }

        $status = $this->request->getPost('status');

        if (!in_array($status, ['todo', 'in_progress', 'review', 'done'])) {
            return $this->jsonResponse(['error' => 'Invalid status'], 400);
        }

        $updateData = ['status' => $status];

        if ($status === 'done' && $task->status !== 'done') {
            $updateData['completed_at'] = date('Y-m-d H:i:s');
        } elseif ($status !== 'done') {
            $updateData['completed_at'] = null;
        }

        $taskModel->update($id, $updateData);
        $this->logActivity('task_status_updated', "Updated task '{$task->title}' status to {$status}", $task->project_id, $id);

        return $this->jsonResponse(['message' => 'Status updated successfully']);
    }

    public function addComment(int $taskId)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($taskId);

        if (!$task) {
            return redirect()->back()->with('error', 'Task not found.');
        }

        $rules = ['content' => 'required'];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $commentModel = model('App\Models\TaskCommentModel');
        $commentModel->insert([
            'task_id' => $taskId,
            'user_id' => $this->getCurrentUserId(),
            'content' => $this->request->getPost('content'),
        ]);

        $this->logActivity('comment_added', "Added comment on task: {$task->title}", $task->project_id, $taskId);

        return redirect()->back()->with('success', 'Comment added successfully.');
    }
}
