<?php

namespace Tests\App\Models;

use App\Models\ProjectModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ProjectModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testGetProjectStatsReturnsAllKeys(): void
    {
        $model = new ProjectModel();
        $stats = $model->getProjectStats();

        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('active', $stats);
        $this->assertArrayHasKey('completed', $stats);
        $this->assertArrayHasKey('on_hold', $stats);
    }

    public function testGetProjectStatsSumsCorrectly(): void
    {
        $model = new ProjectModel();
        $stats = $model->getProjectStats();

        $expectedTotal = $stats['active'] + $stats['completed'] + $stats['on_hold'];
        // Planning + cancelled not counted in stats, so total >= sum of tracked statuses
        $this->assertGreaterThanOrEqual($expectedTotal, $stats['total']);
    }

    public function testGetRecentProjectsReturnsLimitedResults(): void
    {
        $model = new ProjectModel();
        $projects = $model->getRecentProjects(2);

        $this->assertLessThanOrEqual(2, count($projects));
    }

    public function testGetProjectWithMembersIncludesComputedFields(): void
    {
        $model = new ProjectModel();

        // Insert a project
        $projectId = $model->insert([
            'name'        => 'Test Project',
            'description' => 'A test project',
            'status'      => 'active',
            'priority'    => 'medium',
            'created_by'  => 1,
        ]);

        $project = $model->getProjectWithMembers($projectId);

        $this->assertNotNull($project);
        $this->assertSame(0, (int) $project->member_count);
        $this->assertSame(0, (int) $project->task_count);
        $this->assertSame(0, (int) $project->completed_tasks);
    }

    public function testGetProjectsByUserReturnsUserProjects(): void
    {
        $model = new ProjectModel();
        $db    = $model->db;

        // Insert a project created by admin (user id 1)
        $projectId = $model->insert([
            'name'        => 'Admin Project',
            'description' => 'Created by admin',
            'status'      => 'active',
            'priority'    => 'high',
            'created_by'  => 1,
        ]);

        // Add admin as a member (INNER JOIN requires explicit membership)
        $db->table('project_members')->insert([
            'project_id' => $projectId,
            'user_id'    => 1,
            'role'       => 'manager',
        ]);

        $projects = $model->getProjectsByUser(1);
        $this->assertNotEmpty($projects);

        // Member (user id 3) should not have this project since they're not a member
        $memberProjects = $model->getProjectsByUser(3);
        $this->assertEmpty($memberProjects);
    }
}
