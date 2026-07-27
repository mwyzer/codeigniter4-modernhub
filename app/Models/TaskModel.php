<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Entities\Task;

class TaskModel extends Model
{
    protected $table            = 'tasks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = Task::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id', 'title', 'description', 'status', 'priority',
        'assigned_to', 'created_by', 'due_date', 'completed_at'
    ];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'project_id'  => 'required|numeric',
        'title'       => 'required|max_length[255]',
        'status'      => 'required|in_list[todo,in_progress,review,done]',
        'priority'    => 'required|in_list[low,medium,high,urgent]',
        'assigned_to' => 'permit_empty|numeric',
        'due_date'    => 'permit_empty|valid_date',
        'created_by'  => 'required|numeric',
    ];

    public function getProjectTasks(int $projectId): array
    {
        return $this->where('project_id', $projectId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getTasksByUser(int $userId): array
    {
        return $this->where('assigned_to', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    public function getTaskWithRelations(int $id)
    {
        return $this->select('tasks.*, 
                    assigned.full_name as assigned_to_name, 
                    assigned.username as assigned_to_username,
                    creator.full_name as created_by_name')
                    ->join('users as assigned', 'assigned.id = tasks.assigned_to', 'left')
                    ->join('users as creator', 'creator.id = tasks.created_by', 'left')
                    ->find($id);
    }

    public function getTaskStats(int $projectId = null): array
    {
        $builder = $this->db->table($this->table)
                      ->selectCount('id', 'total')
                      ->select("COUNT(CASE WHEN status = 'todo' THEN 1 END) as todo")
                      ->select("COUNT(CASE WHEN status = 'in_progress' THEN 1 END) as in_progress")
                      ->select("COUNT(CASE WHEN status = 'review' THEN 1 END) as review")
                      ->select("COUNT(CASE WHEN status = 'done' THEN 1 END) as done");

        if ($projectId) {
            $builder->where('project_id', $projectId);
        }

        $result = $builder->get()->getRowArray();
        return $result ?: [
            'total' => 0, 'todo' => 0, 'in_progress' => 0, 'review' => 0, 'done' => 0
        ];
    }

    public function getUpcomingDeadlines(int $days = 7): array
    {
        return $this->select('tasks.*, projects.name as project_name')
                    ->join('projects', 'projects.id = tasks.project_id')
                    ->where('tasks.status !=', 'done')
                    ->where('tasks.due_date >=', date('Y-m-d'))
                    ->where('tasks.due_date <=', date('Y-m-d', strtotime("+{$days} days")))
                    ->orderBy('tasks.due_date', 'ASC')
                    ->findAll();
    }
}
