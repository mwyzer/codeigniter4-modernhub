<?php

namespace Tests\App\Entities;

use App\Entities\Task;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class TaskEntityTest extends CIUnitTestCase
{
    public function testGetStatusBadgeTodo(): void
    {
        $task = new Task(['status' => 'todo']);
        $this->assertStringContainsString('bg-gray-100', $task->getStatusBadge());
    }

    public function testGetStatusBadgeInProgress(): void
    {
        $task = new Task(['status' => 'in_progress']);
        $this->assertStringContainsString('bg-blue-100', $task->getStatusBadge());
    }

    public function testGetStatusBadgeReview(): void
    {
        $task = new Task(['status' => 'review']);
        $this->assertStringContainsString('bg-yellow-100', $task->getStatusBadge());
    }

    public function testGetStatusBadgeDone(): void
    {
        $task = new Task(['status' => 'done']);
        $this->assertStringContainsString('bg-green-100', $task->getStatusBadge());
    }

    public function testGetStatusBadgeDefaultForUnknown(): void
    {
        $task = new Task(['status' => 'unknown']);
        $this->assertStringContainsString('bg-gray-100', $task->getStatusBadge());
    }

    public function testGetStatusIconReturnsCorrectIcons(): void
    {
        $task = new Task(['status' => 'todo']);
        $this->assertSame('ri-checkbox-blank-circle-line', $task->getStatusIcon());

        $task->status = 'done';
        $this->assertSame('ri-checkbox-circle-fill', $task->getStatusIcon());

        $task->status = 'unknown';
        $this->assertSame('ri-question-line', $task->getStatusIcon());
    }

    public function testGetPriorityBadgeLow(): void
    {
        $task = new Task(['priority' => 'low']);
        $this->assertStringContainsString('bg-gray-100', $task->getPriorityBadge());
    }

    public function testGetPriorityBadgeUrgent(): void
    {
        $task = new Task(['priority' => 'urgent']);
        $this->assertStringContainsString('bg-red-100', $task->getPriorityBadge());
    }

    public function testIsOverdueReturnsTrueWhenPastDueAndNotDone(): void
    {
        $task = new Task([
            'status'   => 'in_progress',
            'due_date' => '2020-01-01',
        ]);
        $this->assertTrue($task->isOverdue());
    }

    public function testIsOverdueReturnsFalseWhenPastDueButDone(): void
    {
        $task = new Task([
            'status'   => 'done',
            'due_date' => '2020-01-01',
        ]);
        $this->assertFalse($task->isOverdue());
    }

    public function testIsOverdueReturnsFalseWhenFutureDue(): void
    {
        $task = new Task([
            'status'   => 'in_progress',
            'due_date' => date('Y-m-d', strtotime('+30 days')),
        ]);
        $this->assertFalse($task->isOverdue());
    }

    public function testIsOverdueReturnsFalseWhenNoDueDate(): void
    {
        $task = new Task(['status' => 'in_progress']);
        $this->assertFalse($task->isOverdue());
    }

    public function testIsAssignedToReturnsTrueForMatchingUser(): void
    {
        $task = new Task(['assigned_to' => 5]);
        $this->assertTrue($task->isAssignedTo(5));
    }

    public function testIsAssignedToReturnsFalseForDifferentUser(): void
    {
        $task = new Task(['assigned_to' => 5]);
        $this->assertFalse($task->isAssignedTo(3));
    }

    public function testIsAssignedToReturnsFalseWhenNotAssigned(): void
    {
        $task = new Task(['assigned_to' => null]);
        $this->assertFalse($task->isAssignedTo(1));
    }
}
