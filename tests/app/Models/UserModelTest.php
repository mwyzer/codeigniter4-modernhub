<?php

namespace Tests\App\Models;

use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class UserModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    // For DatabaseTestTrait
    protected $namespace = null;
    protected $refresh    = true;
    protected $seed       = 'DatabaseSeeder';
    protected $basePath   = APPPATH . 'Database/';

    public function testFindByEmailReturnsUserForValidEmail(): void
    {
        $model  = new UserModel();
        $result = $model->findByEmail('admin@modernhub.dev');

        $this->assertNotNull($result);
        $this->assertSame('admin@modernhub.dev', $result->email);
        $this->assertSame('admin', $result->role);
        $this->assertSame('System Administrator', $result->full_name);
    }

    public function testFindByEmailReturnsNullForMissingEmail(): void
    {
        $model  = new UserModel();
        $result = $model->findByEmail('nobody@nowhere.com');

        $this->assertNull($result);
    }

    public function testFindByUsernameReturnsUserForValidUsername(): void
    {
        $model  = new UserModel();
        $result = $model->findByUsername('manager');

        $this->assertNotNull($result);
        $this->assertSame('manager@modernhub.dev', $result->email);
        $this->assertSame('manager', $result->role);
    }

    public function testFindByUsernameReturnsNullForMissingUsername(): void
    {
        $model  = new UserModel();
        $result = $model->findByUsername('nobody');

        $this->assertNull($result);
    }

    public function testGetTotalUsersReturnsCorrectCount(): void
    {
        $model = new UserModel();
        $count = $model->getTotalUsers();

        // 3 seed users
        $this->assertSame(3, $count);
    }

    public function testGetNewUsersThisMonthReturnsPositiveCount(): void
    {
        $model = new UserModel();
        $count = $model->getNewUsersThisMonth();

        // All seed users were created this month
        $this->assertSame(3, $count);
    }

    public function testGetUsersByRoleFiltersCorrectly(): void
    {
        $model   = new UserModel();
        $admins  = $model->getUsersByRole('admin');
        $members = $model->getUsersByRole('member');

        $this->assertCount(1, $admins);
        $this->assertCount(1, $members);
        $this->assertSame('admin', $admins[0]->role);
        $this->assertSame('member', $members[0]->role);
    }

    public function testGetActiveUsersReturnsOnlyActiveUsers(): void
    {
        $model  = new UserModel();
        $active = $model->getActiveUsers();

        $this->assertCount(3, $active);
        foreach ($active as $user) {
            $this->assertTrue((bool) $user->is_active);
        }
    }

    public function testInsertHashesPassword(): void
    {
        $model = new UserModel();
        $id    = $model->insert([
            'username'  => 'testuser',
            'email'     => 'test@example.com',
            'password'  => 'plaintext',
            'full_name' => 'Test User',
            'role'      => 'member',
        ]);

        $this->assertIsInt($id);

        // Fetch raw from DB to verify hashing
        $db   = $model->db;
        $row  = $db->table('users')->where('id', $id)->get()->getRowArray();

        $this->assertStringStartsWith('$2y$', $row['password']);
        $this->assertTrue(password_verify('plaintext', $row['password']));
    }

    public function testUpdateHashesPassword(): void
    {
        $model = new UserModel();
        $user  = $model->findByEmail('member@modernhub.dev');

        $model->update($user->id, ['password' => 'newpassword']);

        $updated = $model->find($user->id);
        $this->assertTrue($updated->verifyPassword('newpassword'));
    }
}
