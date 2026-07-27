<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Project;

class ProjectModel extends Model
{
    protected $table            = 'projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Project::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name', 'description', 'status', 'priority',
        'start_date', 'end_date', 'created_by'
    ];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name'        => 'required|max_length[255]',
        'status'      => 'required|in_list[planning,active,on_hold,completed,cancelled]',
        'priority'    => 'required|in_list[low,medium,high,urgent]',
        'start_date'  => 'permit_empty|valid_date',
        'end_date'    => 'permit_empty|valid_date',
        'created_by'  => 'required|numeric',
    ];

    public function getProjectsByUser(int $userId): array
    {
        return $this->select('projects.*')
                    ->join('project_members', 'project_members.project_id = projects.id')
                    ->where('project_members.user_id', $userId)
                    ->orWhere('projects.created_by', $userId)
                    ->groupBy('projects.id')
                    ->findAll();
    }

    public function getProjectWithMembers(int $id)
    {
        return $this->select('projects.*, (SELECT COUNT(*) FROM project_members WHERE project_members.project_id = projects.id) as member_count, (SELECT COUNT(*) FROM tasks WHERE tasks.project_id = projects.id) as task_count, (SELECT COUNT(*) FROM tasks WHERE tasks.project_id = projects.id AND tasks.status = "done") as completed_tasks')
                    ->find($id);
    }

    public function getProjectStats(): array
    {
        return [
            'total'       => $this->countAllResults(false),
            'active'      => $this->db->table($this->table)->where('status', 'active')->countAllResults(false),
            'completed'   => $this->db->table($this->table)->where('status', 'completed')->countAllResults(false),
            'on_hold'     => $this->db->table($this->table)->where('status', 'on_hold')->countAllResults(false),
        ];
    }

    public function getRecentProjects(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->findAll($limit);
    }
}
