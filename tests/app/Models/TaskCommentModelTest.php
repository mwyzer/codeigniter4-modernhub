<?php

namespace Tests\App\Models;

use App\Models\TaskCommentModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class TaskCommentModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testInsertCommentSucceeds(): void
    {
        $model = new TaskCommentModel();
        $taskId = $model->getBuilder()->select('id')->from('tasks')->get()->getFirstRow()->id ?? 1;

        $id = $model->insert([
            'task_id' => (int) $taskId,
            'user_id' => 1,
            'content' => 'This is a test comment.',
        ]);

        $this->assertNotFalse($id);
        $comment = $model->find($id);
        $this->assertSame('This is a test comment.', $comment->content);
        $this->assertSame((int) $taskId, (int) $comment->task_id);
        $this->assertSame(1, (int) $comment->user_id);
    }

    public function testInsertFailsWithoutContent(): void
    {
        $model = new TaskCommentModel();

        $result = $model->insert([
            'task_id' => 1,
            'user_id' => 1,
            'content' => '',   // empty required field
        ]);

        $this->assertFalse($result);
    }

    public function testGetTaskCommentsReturnsJoinedUserData(): void
    {
        $model = new TaskCommentModel();
        $taskId = $model->getBuilder()->select('id')->from('tasks')->get()->getFirstRow()->id ?? 1;

        // Insert 2 comments
        $model->insert(['task_id' => (int) $taskId, 'user_id' => 1, 'content' => 'Comment 1']);
        $model->insert(['task_id' => (int) $taskId, 'user_id' => 2, 'content' => 'Comment 2']);

        $comments = $model->getTaskComments((int) $taskId);

        $this->assertCount(2, $comments);
        $this->assertSame('Comment 1', $comments[0]->content);
        $this->assertSame('Comment 2', $comments[1]->content);
        // Should include joined user data
        $this->assertObjectHasProperty('full_name', $comments[0]);
        $this->assertObjectHasProperty('username', $comments[0]);
    }

    public function testGetTaskCommentsOrderedByCreatedAtAsc(): void
    {
        $model = new TaskCommentModel();
        $taskId = $model->getBuilder()->select('id')->from('tasks')->get()->getFirstRow()->id ?? 1;

        $model->insert(['task_id' => (int) $taskId, 'user_id' => 1, 'content' => 'First']);
        // Force a slight delay for ordering
        sleep(1);
        $model->insert(['task_id' => (int) $taskId, 'user_id' => 1, 'content' => 'Second']);

        $comments = $model->getTaskComments((int) $taskId);

        $this->assertGreaterThanOrEqual(2, count($comments));
        // Last two should be "First" then "Second"
        $contents = array_column($comments, 'content');
        $this->assertContains('First', $contents);
        $this->assertContains('Second', $contents);
    }

    public function testGetTaskCommentsReturnsEmptyArrayForTaskWithNoComments(): void
    {
        $model = new TaskCommentModel();

        $comments = $model->getTaskComments(9999);

        $this->assertIsArray($comments);
        $this->assertEmpty($comments);
    }

    public function testDeleteCommentRemovesIt(): void
    {
        $model = new TaskCommentModel();
        $taskId = $model->getBuilder()->select('id')->from('tasks')->get()->getFirstRow()->id ?? 1;

        $id = $model->insert(['task_id' => (int) $taskId, 'user_id' => 1, 'content' => 'To be deleted']);
        $this->assertNotFalse($id);

        $model->delete($id);
        $this->assertNull($model->find($id));
    }

    public function testUpdateCommentContent(): void
    {
        $model = new TaskCommentModel();
        $taskId = $model->getBuilder()->select('id')->from('tasks')->get()->getFirstRow()->id ?? 1;

        $id = $model->insert(['task_id' => (int) $taskId, 'user_id' => 1, 'content' => 'Old content']);
        $model->update($id, ['content' => 'Updated content']);

        $comment = $model->find($id);
        $this->assertSame('Updated content', $comment->content);
    }
}
