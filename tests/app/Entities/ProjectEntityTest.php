<?php

namespace Tests\App\Entities;

use App\Entities\Project;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class ProjectEntityTest extends CIUnitTestCase
{
    public function testGetStatusBadgeReturnsPlanningClass(): void
    {
        $project = new Project(['status' => 'planning']);
        $this->assertStringContainsString('bg-yellow-100', $project->getStatusBadge());
    }

    public function testGetStatusBadgeReturnsActiveClass(): void
    {
        $project = new Project(['status' => 'active']);
        $this->assertStringContainsString('bg-green-100', $project->getStatusBadge());
    }

    public function testGetStatusBadgeReturnsOnHoldClass(): void
    {
        $project = new Project(['status' => 'on_hold']);
        $this->assertStringContainsString('bg-orange-100', $project->getStatusBadge());
    }

    public function testGetStatusBadgeReturnsCompletedClass(): void
    {
        $project = new Project(['status' => 'completed']);
        $this->assertStringContainsString('bg-blue-100', $project->getStatusBadge());
    }

    public function testGetStatusBadgeReturnsCancelledClass(): void
    {
        $project = new Project(['status' => 'cancelled']);
        $this->assertStringContainsString('bg-red-100', $project->getStatusBadge());
    }

    public function testGetStatusBadgeReturnsDefaultForUnknownStatus(): void
    {
        $project = new Project(['status' => 'unknown']);
        $this->assertStringContainsString('bg-gray-100', $project->getStatusBadge());
    }

    public function testGetPriorityBadgeLow(): void
    {
        $project = new Project(['priority' => 'low']);
        $this->assertStringContainsString('bg-gray-100', $project->getPriorityBadge());
    }

    public function testGetPriorityBadgeMedium(): void
    {
        $project = new Project(['priority' => 'medium']);
        $this->assertStringContainsString('bg-blue-100', $project->getPriorityBadge());
    }

    public function testGetPriorityBadgeHigh(): void
    {
        $project = new Project(['priority' => 'high']);
        $this->assertStringContainsString('bg-orange-100', $project->getPriorityBadge());
    }

    public function testGetPriorityBadgeUrgent(): void
    {
        $project = new Project(['priority' => 'urgent']);
        $this->assertStringContainsString('bg-red-100', $project->getPriorityBadge());
    }

    public function testGetProgressReturnsZeroWhenNoTasks(): void
    {
        $project = new Project(['task_count' => 0, 'completed_tasks' => 0]);
        $this->assertSame(0, $project->getProgress());
    }

    public function testGetProgressReturnsZeroWhenTaskCountZero(): void
    {
        $project = new Project(['task_count' => 0, 'completed_tasks' => 5]);
        $this->assertSame(0, $project->getProgress());
    }

    public function testGetProgressReturnsZeroWhenNoDoneTasks(): void
    {
        $project = new Project(['task_count' => 10, 'completed_tasks' => 0]);
        $this->assertSame(0, $project->getProgress());
    }

    public function testGetProgressReturnsFiftyPercent(): void
    {
        $project = new Project(['task_count' => 4, 'completed_tasks' => 2]);
        $this->assertSame(50, $project->getProgress());
    }

    public function testGetProgressReturnsHundredPercent(): void
    {
        $project = new Project(['task_count' => 5, 'completed_tasks' => 5]);
        $this->assertSame(100, $project->getProgress());
    }

    public function testGetProgressRoundsCorrectly(): void
    {
        $project = new Project(['task_count' => 3, 'completed_tasks' => 1]);
        $this->assertSame(33, $project->getProgress()); // 33.33 → 33
    }

    public function testIsActiveReturnsTrue(): void
    {
        $project = new Project(['status' => 'active']);
        $this->assertTrue($project->isActive());
    }

    public function testIsActiveReturnsFalseForOtherStatuses(): void
    {
        $project = new Project(['status' => 'planning']);
        $this->assertFalse($project->isActive());

        $project->status = 'completed';
        $this->assertFalse($project->isActive());
    }

    public function testIsCompletedReturnsTrue(): void
    {
        $project = new Project(['status' => 'completed']);
        $this->assertTrue($project->isCompleted());
    }

    public function testIsCompletedReturnsFalseForOtherStatuses(): void
    {
        $project = new Project(['status' => 'active']);
        $this->assertFalse($project->isCompleted());

        $project->status = 'planning';
        $this->assertFalse($project->isCompleted());
    }
}
