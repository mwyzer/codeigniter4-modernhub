<?php

namespace App\Controllers;

class Members extends BaseController
{
    public function index(int $projectId)
    {
        $projectModel = model('App\Models\ProjectModel');
        $memberModel  = model('App\Models\ProjectMemberModel');
        $userModel    = model('App\Models\UserModel');

        $project = $projectModel->find($projectId);
        if (!$project) {
            return redirect()->to('/projects')->with('error', 'Project not found.');
        }

        $data = $this->getPageData('Project Members', 'members');
        $data['project'] = $project;
        $data['members'] = $memberModel->getProjectMembers($projectId);
        
        // Get available users (not already members)
        $memberIds = array_column($data['members'], 'user_id');
        $data['availableUsers'] = $userModel->whereNotIn('id', $memberIds ?: [0])->findAll();

        return view('members/index', $data);
    }

    public function add(int $projectId)
    {
        $rules = [
            'user_id' => 'required|numeric',
            'role'    => 'required|in_list[manager,member]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $memberModel = model('App\Models\ProjectMemberModel');

        // Check if already a member
        if ($memberModel->isMember($projectId, $this->request->getPost('user_id'))) {
            return redirect()->back()->with('error', 'User is already a member of this project.');
        }

        $memberModel->insert([
            'project_id' => $projectId,
            'user_id'    => $this->request->getPost('user_id'),
            'role'       => $this->request->getPost('role'),
        ]);

        $this->logActivity('member_added', "Added member to project", $projectId);

        return redirect()->back()->with('success', 'Member added successfully.');
    }

    public function remove(int $projectId, int $memberId)
    {
        $memberModel = model('App\Models\ProjectMemberModel');
        $memberModel->delete($memberId);

        $this->logActivity('member_removed', "Removed member from project", $projectId);

        return redirect()->back()->with('success', 'Member removed successfully.');
    }
}
