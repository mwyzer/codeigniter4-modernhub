<?php

namespace Tests\App\Models;

use App\Models\TaskModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class TaskModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testGetTaskStatsReturnsAllKeys(): void
    {
        $model = new TaskModel();
        $stats = $model->getTaskStats();

        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('todo', $stats);
        $this->assertArrayHasKey('in_progress', $stats);
        $this->assertArrayHasKey('review', $stats);
        $this->assertArrayHasKey('done', $stats);
    }

    public function testGetTaskStatsSumsStatusesToTotal(): void
    {
        $model = new TaskModel();
        $stats = $model->getTaskStats();

        $statusSum = (int) $stats['todo'] + (int) $stats['in_progress'] + (int) $stats['review'] + (int) $stats['done'];
        $this->assertEquals((int) $stats['total'], $statusSum);
    }

    public function testGetTaskStatsWithNoTasksReturnsZeros(): void
    {
        $model = new TaskModel();
        $stats = $model->getTaskStats();

        $this->assertEquals(0, (int) $stats['total']);
        $this->assertEquals(0, (int) $stats['todo']);
        $this->assertEquals(0, (int) $stats['in_progress']);
        $this->assertEquals(0, (int) $stats['review']);
        $this->assertEquals(0, (int) $stats['done']);
    }

    public function testGetTaskStatsFiltersByProject(): void
    {
        $model = new TaskModel();

        // Create a project
        $db = $model->db;
        $db->table('projects')->insert([
            'name'       => 'Stats Project',
            'status'     => 'active',
            'priority'   => 'medium',
            'created_by' => 1,
        ]);
        $projectId = $db->insertID();

        // Insert tasks for this project
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Task 1',
            'status'      => 'todo',
            'priority'    => 'medium',
            'created_by'  => 1,
        ]);
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Task 2',
            'status'      => 'done',
            'priority'    => 'low',
            'created_by'  => 1,
        ]);

        $stats = $model->getTaskStats($projectId);

        $this->assertEquals(2, (int) $stats['total']);
        $this->assertEquals(1, (int) $stats['todo']);
        $this->assertEquals(1, (int) $stats['done']);
        $this->assertEquals(0, (int) $stats['in_progress']);
        $this->assertEquals(0, (int) $stats['review']);
    }

    public function testGetProjectTasksReturnsOnlyProjectTasks(): void
    {
        $model = new TaskModel();
        $db    = $model->db;

        // Create two projects
        $db->table('projects')->insert([
            'name' => 'Project A', 'status' => 'active', 'priority' => 'medium', 'created_by' => 1,
        ]);
        $projectA = $db->insertID();
        $db->table('projects')->insert([
            'name' => 'Project B', 'status' => 'active', 'priority' => 'medium', 'created_by' => 1,
        ]);
        $projectB = $db->insertID();

        // Insert tasks for Project A
        $model->insert([
            'project_id'  => $projectA,
            'title'       => 'Task A1',
            'status'      => 'todo',
            'priority'    => 'medium',
            'created_by'  => 1,
        ]);

        $tasks = $model->getProjectTasks($projectA);
        $this->assertCount(1, $tasks);
        $this->assertSame('Task A1', $tasks[0]->title);

        $tasksB = $model->getProjectTasks($projectB);
        $this->assertCount(0, $tasksB);
    }

    public function testGetTasksByUserReturnsAssignedTasks(): void
    {
        $model = new TaskModel();
        $db    = $model->db;

        // Need a project first
        $db->table('projects')->insert([
            'name' => 'Assignment Project', 'status' => 'active', 'priority' => 'medium', 'created_by' => 1,
        ]);
        $projectId = $db->insertID();

        // Insert task assigned to user 2 (manager)
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Assigned Task',
            'status'      => 'todo',
            'priority'    => 'high',
            'assigned_to' => 2,
            'created_by'  => 1,
        ]);

        $tasks = $model->getTasksByUser(2);
        $this->assertCount(1, $tasks);

        // User 3 with no assignments
        $tasksNone = $model->getTasksByUser(3);
        $this->assertCount(0, $tasksNone);
    }

    public function testGetTaskWithRelationsIncludesJoinedFields(): void
    {
        $model = new TaskModel();
        $db    = $model->db;

        $db->table('projects')->insert([
            'name' => 'Relations Project', 'status' => 'active', 'priority' => 'medium', 'created_by' => 1,
        ]);
        $projectId = $db->insertID();

        $taskId = $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Relation Test Task',
            'status'      => 'in_progress',
            'priority'    => 'medium',
            'assigned_to' => 2,
            'created_by'  => 1,
        ]);

        $task = $model->getTaskWithRelations($taskId);

        $this->assertNotNull($task);
        $this->assertSame('Project Manager', $task->assigned_to_name);
        $this->assertSame('System Administrator', $task->created_by_name);
    }

    public function testGetUpcomingDeadlinesReturnsTasksDueWithinDays(): void
    {
        $model = new TaskModel();
        $db    = $model->db;

        $db->table('projects')->insert([
            'name' => 'Deadline Project', 'status' => 'active', 'priority' => 'medium', 'created_by' => 1,
        ]);
        $projectId = $db->insertID();

        // Task due tomorrow
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Urgent Task',
            'status'      => 'todo',
            'priority'    => 'urgent',
            'due_date'    => date('Y-m-d', strtotime('+1 day')),
            'created_by'  => 1,
        ]);

        // Task due in 30 days (outside 7-day window)
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Far Future Task',
            'status'      => 'todo',
            'priority'    => 'low',
            'due_date'    => date('Y-m-d', strtotime('+30 days')),
            'created_by'  => 1,
        ]);

        // Already done (should be excluded)
        $model->insert([
            'project_id'  => $projectId,
            'title'       => 'Done Task',
            'status'      => 'done',
            'priority'    => 'medium',
            'due_date'    => date('Y-m-d', strtotime('+2 days')),
            'created_by'  => 1,
        ]);

        $upcoming = $model->getUpcomingDeadlines(7);

        // Only "Urgent Task" should be returned (due within 7 days, not done)
        $this->assertCount(1, $upcoming);
        $this->assertSame('Urgent Task', $upcoming[0]->title);
        $this->assertSame('Deadline Project', $upcoming[0]->project_name);
    }
}
