<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class Tasks extends BaseController
{
    public function index(int $projectId)
    {
        $taskModel = model('App\Models\TaskModel');
        $tasks = $taskModel->getProjectTasks($projectId);

        return $this->jsonResponse($tasks);
    }

    public function show(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->getTaskWithRelations($id);

        if (!$task) {
            return $this->jsonResponse(['error' => 'Task not found'], 404);
        }

        return $this->jsonResponse($task);
    }

    public function store()
    {
        $rules = [
            'project_id' => 'required|numeric',
            'title'      => 'required',
            'status'     => 'required|in_list[todo,in_progress,review,done]',
            'priority'   => 'required|in_list[low,medium,high,urgent]',
        ];

        if (!$this->validate($rules)) {
            return $this->jsonResponse(['errors' => $this->validator->getErrors()], 400);
        }

        $taskModel = model('App\Models\TaskModel');
        $taskId = $taskModel->insert([
            'project_id'  => $this->request->getPost('project_id'),
            'title'       => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'status'      => $this->request->getPost('status'),
            'priority'    => $this->request->getPost('priority'),
            'assigned_to' => $this->request->getPost('assigned_to'),
            'due_date'    => $this->request->getPost('due_date'),
            'created_by'  => $this->getCurrentUserId(),
        ]);

        return $this->jsonResponse(['id' => $taskId, 'message' => 'Task created'], 201);
    }

    public function update(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return $this->jsonResponse(['error' => 'Task not found'], 404);
        }

        $taskModel->update($id, $this->request->getJSON(true));

        return $this->jsonResponse(['message' => 'Task updated']);
    }

    public function delete(int $id)
    {
        $taskModel = model('App\Models\TaskModel');
        $task = $taskModel->find($id);

        if (!$task) {
            return $this->jsonResponse(['error' => 'Task not found'], 404);
        }

        $taskModel->delete($id);

        return $this->jsonResponse(['message' => 'Task deleted']);
    }
}
