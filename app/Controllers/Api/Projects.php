<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class Projects extends BaseController
{
    public function index()
    {
        $projectModel = model('App\Models\ProjectModel');
        $role = $this->getCurrentRole();
        $userId = $this->getCurrentUserId();

        if ($role === 'admin') {
            $projects = $projectModel->findAll();
        } else {
            $projects = $projectModel->getProjectsByUser($userId);
        }

        return $this->jsonResponse($projects);
    }

    public function show(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->getProjectWithMembers($id);

        if (!$project) {
            return $this->jsonResponse(['error' => 'Project not found'], 404);
        }

        return $this->jsonResponse($project);
    }

    public function store()
    {
        $rules = [
            'name'     => 'required',
            'status'   => 'required|in_list[planning,active,on_hold,completed,cancelled]',
            'priority' => 'required|in_list[low,medium,high,urgent]',
        ];

        if (!$this->validate($rules)) {
            return $this->jsonResponse(['errors' => $this->validator->getErrors()], 400);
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

        return $this->jsonResponse(['id' => $projectId, 'message' => 'Project created'], 201);
    }

    public function update(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($id);

        if (!$project) {
            return $this->jsonResponse(['error' => 'Project not found'], 404);
        }

        $projectModel->update($id, $this->request->getJSON(true));

        return $this->jsonResponse(['message' => 'Project updated']);
    }

    public function delete(int $id)
    {
        $projectModel = model('App\Models\ProjectModel');
        $project = $projectModel->find($id);

        if (!$project) {
            return $this->jsonResponse(['error' => 'Project not found'], 404);
        }

        $projectModel->delete($id);

        return $this->jsonResponse(['message' => 'Project deleted']);
    }
}
