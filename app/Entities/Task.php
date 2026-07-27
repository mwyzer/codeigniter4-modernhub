<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Task extends Entity
{
    protected $dates = ['created_at', 'updated_at', 'deleted_at', 'due_date', 'completed_at'];
    protected $casts = [
        'project_id'  => 'integer',
        'assigned_to' => '?integer',
        'created_by'  => 'integer',
    ];

    public function getStatusBadge(): string
    {
        $badges = [
            'todo'        => 'bg-gray-100 text-gray-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'review'      => 'bg-yellow-100 text-yellow-800',
            'done'        => 'bg-green-100 text-green-800',
        ];
        return $badges[$this->attributes['status']] ?? 'bg-gray-100 text-gray-800';
    }

    public function getStatusIcon(): string
    {
        $icons = [
            'todo'        => 'ri-checkbox-blank-circle-line',
            'in_progress' => 'ri-time-line',
            'review'      => 'ri-eye-line',
            'done'        => 'ri-checkbox-circle-fill',
        ];
        return $icons[$this->attributes['status']] ?? 'ri-question-line';
    }

    public function getPriorityBadge(): string
    {
        $badges = [
            'low'    => 'bg-gray-100 text-gray-800',
            'medium' => 'bg-blue-100 text-blue-800',
            'high'   => 'bg-orange-100 text-orange-800',
            'urgent' => 'bg-red-100 text-red-800',
        ];
        return $badges[$this->attributes['priority']] ?? 'bg-gray-100 text-gray-800';
    }

    public function isOverdue(): bool
    {
        if (!isset($this->attributes['due_date']) || !$this->attributes['due_date']) {
            return false;
        }
        return strtotime($this->attributes['due_date']) < time() 
            && $this->attributes['status'] !== 'done';
    }

    public function isAssignedTo(int $userId): bool
    {
        return (int) ($this->attributes['assigned_to'] ?? 0) === $userId;
    }
}
