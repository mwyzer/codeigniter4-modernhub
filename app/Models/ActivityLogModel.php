<?php

namespace App\Models;

use CodeIgniter\Model;

class ActivityLogModel extends Model
{
    protected $table            = 'activity_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id', 'project_id', 'task_id', 'action',
        'description', 'metadata', 'ip_address', 'user_agent'
    ];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    protected $validationRules = [
        'user_id'     => 'permit_empty|numeric',
        'project_id'  => 'permit_empty|numeric',
        'task_id'     => 'permit_empty|numeric',
        'action'      => 'required|max_length[100]',
        'description' => 'permit_empty',
    ];

    public function getRecentLogs(int $limit = 20): array
    {
        return $this->select('activity_logs.*, users.full_name, users.username, users.avatar')
                    ->join('users', 'users.id = activity_logs.user_id', 'left')
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->findAll($limit);
    }

    public function getProjectLogs(int $projectId, int $limit = 50): array
    {
        return $this->select('activity_logs.*, users.full_name, users.username')
                    ->join('users', 'users.id = activity_logs.user_id', 'left')
                    ->where('activity_logs.project_id', $projectId)
                    ->orderBy('activity_logs.created_at', 'DESC')
                    ->findAll($limit);
    }

    public function getUserLogs(int $userId, int $limit = 20): array
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll($limit);
    }

    public function logActivity(array $data): bool
    {
        $data['ip_address'] = service('request')->getIPAddress();
        $data['user_agent'] = service('request')->getUserAgent()->getAgentString();
        
        return $this->insert($data) !== false;
    }
}
