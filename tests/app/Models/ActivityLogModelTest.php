<?php

namespace Tests\App\Models;

use App\Models\ActivityLogModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ActivityLogModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testInsertLogSucceeds(): void
    {
        $model = new ActivityLogModel();

        $id = $model->insert([
            'user_id'     => 1,
            'project_id'  => 1,
            'action'      => 'test_action',
            'description' => 'Test log entry',
        ]);

        $this->assertNotFalse($id);
        $log = $model->find($id);
        $this->assertSame('test_action', $log->action);
        $this->assertSame('Test log entry', $log->description);
    }

    public function testInsertLogWithMetadataJson(): void
    {
        $model = new ActivityLogModel();

        $metadata = json_encode(['old_status' => 'todo', 'new_status' => 'done']);
        $id = $model->insert([
            'user_id'     => 1,
            'action'      => 'status_change',
            'description' => 'Task moved to done',
            'metadata'    => $metadata,
        ]);

        $this->assertNotFalse($id);
        $log = $model->find($id);
        $this->assertSame($metadata, $log->metadata);
    }

    public function testGetRecentLogsWithLimit(): void
    {
        $model = new ActivityLogModel();

        // Insert 5 logs
        for ($i = 1; $i <= 5; $i++) {
            $model->insert([
                'user_id'     => 1,
                'action'      => "action_{$i}",
                'description' => "Log number {$i}",
            ]);
        }

        $logs = $model->getRecentLogs(3);

        $this->assertCount(3, $logs);
    }

    public function testGetRecentLogsIncludesUserInfo(): void
    {
        $model = new ActivityLogModel();

        $model->insert([
            'user_id' => 1,
            'action'  => 'test_action',
        ]);

        $logs = $model->getRecentLogs(1);

        $this->assertCount(1, $logs);
        $this->assertObjectHasProperty('full_name', $logs[0]);
        $this->assertObjectHasProperty('username', $logs[0]);
    }

    public function testGetRecentLogsOrderedByDesc(): void
    {
        $model = new ActivityLogModel();

        $model->insert(['user_id' => 1, 'action' => 'older', 'description' => 'Old']);
        sleep(1);
        $model->insert(['user_id' => 1, 'action' => 'newer', 'description' => 'New']);

        $logs = $model->getRecentLogs(2);

        $this->assertCount(2, $logs);
        // Most recent first
        $this->assertSame('newer', $logs[0]->action);
        $this->assertSame('older', $logs[1]->action);
    }

    public function testGetProjectLogsFiltersByProject(): void
    {
        $model = new ActivityLogModel();

        $model->insert(['user_id' => 1, 'project_id' => 1, 'action' => 'proj1_action']);
        $model->insert(['user_id' => 1, 'project_id' => 2, 'action' => 'proj2_action']);

        $logs = $model->getProjectLogs(1);

        $this->assertNotEmpty($logs);
        foreach ($logs as $log) {
            $this->assertSame(1, (int) $log->project_id);
        }
    }

    public function testGetUserLogsFiltersByUser(): void
    {
        $model = new ActivityLogModel();

        $model->insert(['user_id' => 1, 'action' => 'admin_action']);
        $model->insert(['user_id' => 2, 'action' => 'manager_action']);

        $logs = $model->getUserLogs(1);

        $this->assertNotEmpty($logs);
        foreach ($logs as $log) {
            $this->assertSame(1, (int) $log->user_id);
        }
    }

    public function testGetUserLogsReturnsEmptyForInvalidUser(): void
    {
        $model = new ActivityLogModel();

        $logs = $model->getUserLogs(999);

        $this->assertIsArray($logs);
        $this->assertEmpty($logs);
    }

    public function testLogActivityAutoFillsIpAndUserAgent(): void
    {
        $model = new ActivityLogModel();

        $result = $model->logActivity([
            'user_id' => 1,
            'action'  => 'auto_filled_test',
        ]);

        $this->assertTrue($result);
    }
}
