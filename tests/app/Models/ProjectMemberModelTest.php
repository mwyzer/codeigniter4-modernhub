<?php

namespace Tests\App\Models;

use App\Models\ProjectMemberModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class ProjectMemberModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testIsMemberReturnsTrueWhenUserIsMember(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        // Insert a member
        $model->insert(['project_id' => (int) $projectId, 'user_id' => 2, 'role' => 'member']);

        $this->assertTrue($model->isMember((int) $projectId, 2));
    }

    public function testIsMemberReturnsFalseWhenUserIsNotMember(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        $this->assertFalse($model->isMember((int) $projectId, 999));
    }

    public function testInsertDuplicateMemberFails(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        // First insert succeeds
        $model->insert(['project_id' => (int) $projectId, 'user_id' => 3, 'role' => 'member']);

        // Second insert with same project+user should fail (unique constraint)
        // CI4 may throw exception or return false
        $exceptionCaught = false;
        try {
            $model->insert(['project_id' => (int) $projectId, 'user_id' => 3, 'role' => 'member']);
        } catch (\Exception $e) {
            $exceptionCaught = true;
        }

        $this->assertTrue($exceptionCaught, 'Expected duplicate entry to throw exception');
    }

    public function testGetUserProjectIdsReturnsCorrectArray(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        $model->insert(['project_id' => (int) $projectId, 'user_id' => 2, 'role' => 'manager']);

        $projectIds = $model->getUserProjectIds(2);

        $this->assertIsArray($projectIds);
        $this->assertContains((int) $projectId, $projectIds);
    }

    public function testGetUserProjectIdsReturnsEmptyArrayForNonMember(): void
    {
        $model = new ProjectMemberModel();

        $projectIds = $model->getUserProjectIds(999);

        $this->assertIsArray($projectIds);
        $this->assertEmpty($projectIds);
    }

    public function testGetProjectMembersReturnsJoinedUserInfo(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        $model->insert(['project_id' => (int) $projectId, 'user_id' => 2, 'role' => 'member']);

        $members = $model->getProjectMembers((int) $projectId);

        $this->assertIsArray($members);
        $this->assertNotEmpty($members);
        $this->assertObjectHasProperty('full_name', $members[0]);
        $this->assertObjectHasProperty('username', $members[0]);
        $this->assertObjectHasProperty('email', $members[0]);
    }

    public function testRoleValidationRejectsInvalidRole(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        $result = $model->insert(['project_id' => (int) $projectId, 'user_id' => 2, 'role' => 'admin']);

        $this->assertFalse($result);
    }

    public function testDeleteRemovesMembership(): void
    {
        $model = new ProjectMemberModel();
        $projectId = $model->getBuilder()->select('id')->from('projects')->get()->getFirstRow()->id ?? 1;

        $id = $model->insert(['project_id' => (int) $projectId, 'user_id' => 2, 'role' => 'member']);

        $model->delete($id);
        $this->assertNull($model->find($id));
        $this->assertFalse($model->isMember((int) $projectId, 2));
    }
}
