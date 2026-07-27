<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectMemberModel extends Model
{
    protected $table            = 'project_members';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['project_id', 'user_id', 'role'];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    protected $validationRules = [
        'project_id' => 'required|numeric',
        'user_id'    => 'required|numeric',
        'role'       => 'required|in_list[manager,member]',
    ];

    public function getProjectMembers(int $projectId): array
    {
        return $this->select('project_members.*, users.full_name, users.username, users.email, users.avatar, users.role as user_role')
                    ->join('users', 'users.id = project_members.user_id')
                    ->where('project_members.project_id', $projectId)
                    ->findAll();
    }

    public function isMember(int $projectId, int $userId): bool
    {
        return $this->where('project_id', $projectId)
                    ->where('user_id', $userId)
                    ->first() !== null;
    }

    public function getUserProjectIds(int $userId): array
    {
        $memberships = $this->select('project_id')
                            ->where('user_id', $userId)
                            ->findAll();
        return array_column($memberships, 'project_id');
    }
}
