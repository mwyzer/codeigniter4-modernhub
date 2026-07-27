<?php

namespace Tests\App\Libraries;

use App\Libraries\Auth;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class AuthTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpMethods();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        $this->tearDownMethods();
    }

    private function setUpMethods(): void
    {
        foreach ($this->setUpMethods as $method) {
            $this->{$method}();
        }
    }

    private function tearDownMethods(): void
    {
        foreach ($this->tearDownMethods as $method) {
            $this->{$method}();
        }
    }

    public function testIsLoggedInReturnsFalseWhenNoSession(): void
    {
        $auth = new Auth();
        $this->assertFalse($auth->isLoggedIn());
    }

    public function testHasRoleReturnsFalseWhenNotLoggedIn(): void
    {
        $auth = new Auth();
        $this->assertFalse($auth->hasRole('admin'));
    }

    public function testHasAnyRoleReturnsFalseWhenNotLoggedIn(): void
    {
        $auth = new Auth();
        $this->assertFalse($auth->hasAnyRole(['admin', 'manager']));
    }

    public function testGetCurrentUserReturnsNullWhenNotLoggedIn(): void
    {
        $auth = new Auth();
        $this->assertNull($auth->getCurrentUser());
    }

    public function testAttemptFailsWithInvalidEmail(): void
    {
        $auth = new Auth();
        $result = $auth->attempt('nonexistent@example.com', 'password');

        $this->assertFalse($result);
        $this->assertFalse($auth->isLoggedIn());
    }

    public function testAttemptFailsWithWrongPassword(): void
    {
        $auth = new Auth();
        $result = $auth->attempt('admin@modernhub.dev', 'wrongpassword');

        $this->assertFalse($result);
        $this->assertFalse($auth->isLoggedIn());
    }

    public function testAttemptSucceedsWithValidCredentials(): void
    {
        $auth = new Auth();
        $result = $auth->attempt('admin@modernhub.dev', 'admin123');

        $this->assertTrue($result);
        $this->assertTrue($auth->isLoggedIn());
    }

    public function testAttemptSetsSessionWithCorrectRole(): void
    {
        $auth = new Auth();
        $auth->attempt('admin@modernhub.dev', 'admin123');

        $this->assertTrue($auth->hasRole('admin'));
        $this->assertTrue($auth->hasAnyRole(['admin', 'manager']));
        $this->assertFalse($auth->hasRole('member'));
    }

    public function testGetCurrentUserReturnsUserAfterLogin(): void
    {
        $auth = new Auth();
        $auth->attempt('admin@modernhub.dev', 'admin123');

        $user = $auth->getCurrentUser();
        $this->assertNotNull($user);
        $this->assertSame('admin@modernhub.dev', $user->email);
        $this->assertSame('admin', $user->role);
    }

    public function testLogoutDestroysSession(): void
    {
        $auth = new Auth();
        $auth->attempt('admin@modernhub.dev', 'admin123');
        $this->assertTrue($auth->isLoggedIn());

        $auth->logout();
        $this->assertFalse($auth->isLoggedIn());
        $this->assertNull($auth->getCurrentUser());
    }
}
