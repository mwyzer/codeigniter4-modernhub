<?php

namespace App\Models;

use CodeIgniter\Model;

class TaskCommentModel extends Model
{
    protected $table            = 'task_comments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['task_id', 'user_id', 'content'];

    protected bool $allowEmptyInserts = false;

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = '';

    protected $validationRules = [
        'task_id' => 'required|numeric',
        'user_id' => 'required|numeric',
        'content' => 'required',
    ];

    public function getTaskComments(int $taskId): array
    {
        return $this->select('task_comments.*, users.full_name, users.username, users.avatar')
                    ->join('users', 'users.id = task_comments.user_id')
                    ->where('task_comments.task_id', $taskId)
                    ->orderBy('task_comments.created_at', 'ASC')
                    ->findAll();
    }
}
