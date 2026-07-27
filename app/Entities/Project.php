<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class Project extends Entity
{
    protected $dates = ['created_at', 'updated_at', 'deleted_at', 'start_date', 'end_date'];
    protected $casts = [
        'created_by' => 'integer',
    ];

    public function getStatusBadge(): string
    {
        $badges = [
            'planning'  => 'bg-yellow-100 text-yellow-800',
            'active'    => 'bg-green-100 text-green-800',
            'on_hold'   => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-blue-100 text-blue-800',
            'cancelled' => 'bg-red-100 text-red-800',
        ];
        return $badges[$this->attributes['status']] ?? 'bg-gray-100 text-gray-800';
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

    public function getProgress(): int
    {
        $total = isset($this->attributes['task_count']) ? (int) $this->attributes['task_count'] : 0;
        $done  = isset($this->attributes['completed_tasks']) ? (int) $this->attributes['completed_tasks'] : 0;
        
        if ($total === 0) {
            return 0;
        }
        
        return (int) round(($done / $total) * 100);
    }

    public function isActive(): bool
    {
        return $this->attributes['status'] === 'active';
    }

    public function isCompleted(): bool
    {
        return $this->attributes['status'] === 'completed';
    }
}
