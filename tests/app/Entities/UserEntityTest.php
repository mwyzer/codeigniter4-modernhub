<?php

namespace Tests\App\Entities;

use App\Entities\User;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class UserEntityTest extends CIUnitTestCase
{
    public function testSetPasswordHashesWithBcrypt(): void
    {
        $user = new User();
        $user->setPassword('secret123');

        $hashed = $user->password;

        $this->assertStringStartsWith('$2y$', $hashed);
        $this->assertTrue(password_verify('secret123', $hashed));
    }

    public function testVerifyPasswordSucceedsWithCorrectPassword(): void
    {
        $user = new User();
        $user->setPassword('mypassword');

        $this->assertTrue($user->verifyPassword('mypassword'));
    }

    public function testVerifyPasswordFailsWithWrongPassword(): void
    {
        $user = new User();
        $user->setPassword('correct');

        $this->assertFalse($user->verifyPassword('wrong'));
    }

    public function testIsAdminReturnsTrueForAdminRole(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isManager());
        $this->assertFalse($user->isMember());
    }

    public function testIsManagerReturnsTrueForManagerRole(): void
    {
        $user = new User(['role' => 'manager']);
        $this->assertFalse($user->isAdmin());
        $this->assertTrue($user->isManager());
        $this->assertFalse($user->isMember());
    }

    public function testIsMemberReturnsTrueForMemberRole(): void
    {
        $user = new User(['role' => 'member']);
        $this->assertFalse($user->isAdmin());
        $this->assertFalse($user->isManager());
        $this->assertTrue($user->isMember());
    }

    public function testHasRoleMatchesExactRole(): void
    {
        $user = new User(['role' => 'admin']);

        $this->assertTrue($user->hasRole('admin'));
        $this->assertFalse($user->hasRole('manager'));
    }

    public function testHasAnyRoleMatchesArrayOfRoles(): void
    {
        $user = new User(['role' => 'manager']);

        $this->assertTrue($user->hasAnyRole(['admin', 'manager']));
        $this->assertFalse($user->hasAnyRole(['admin', 'member']));
    }

    public function testGetAvatarUrlReturnsUiAvatarsFallback(): void
    {
        $user = new User([
            'full_name' => 'John Doe',
            'email'     => 'john@example.com',
            'avatar'    => null,
        ]);

        $url = $user->getAvatarUrl();

        $this->assertStringContainsString('ui-avatars.com', $url);
        $this->assertStringContainsString('John+Doe', $url);
        $this->assertStringContainsString('6366f1', $url);
    }

    public function testGetAvatarUrlReturnsCustomAvatarWhenSet(): void
    {
        $user = new User([
            'full_name' => 'John Doe',
            'avatar'    => 'john.png',
        ]);

        $this->assertStringContainsString('assets/avatars/john.png', $user->getAvatarUrl());
    }

    public function testGetRoleBadgeReturnsTailwindClasses(): void
    {
        $admin  = new User(['role' => 'admin']);
        $member = new User(['role' => 'member']);

        $this->assertStringContainsString('purple', $admin->getRoleBadge());
        $this->assertStringContainsString('green', $member->getRoleBadge());
    }

    public function testGetRoleLabelReturnsCapitalizedRole(): void
    {
        $user = new User(['role' => 'manager']);
        $this->assertSame('Manager', $user->getRoleLabel());
    }
}
