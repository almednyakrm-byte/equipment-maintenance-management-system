<?php

namespace App\Tests\Unit\Auth;

use App\Auth\Auth;
use App\Auth\User;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use Doctrine\DBAL\Connection;
use Doctrine\DBAL\DriverManager;

class TestAuth extends TestCase
{
    private $auth;
    private $connection;

    protected function setUp(): void
    {
        $this->connection = $this->createMock(Connection::class);
        $this->auth = new Auth($this->connection);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE username = ?', [$username])
            ->willReturn([
                ['id' => 1, 'username' => $username, 'password' => $password],
            ]);

        $this->auth->login($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->connection->expects($this->once())
            ->method('executeQuery')
            ->with('SELECT * FROM users WHERE username = ?', [$username])
            ->willReturn([]);

        $this->auth->login($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->connection->expects($this->once())
            ->method('insert')
            ->with('users', ['username' => $username, 'password' => $password]);

        $this->auth->register($username, $password);

        $this->assertTrue($this->auth->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->connection->expects($this->once())
            ->method('insert')
            ->with('users', ['username' => $username, 'password' => $password])
            ->willThrowException(new \Exception('Database error'));

        $this->auth->register($username, $password);

        $this->assertFalse($this->auth->isLoggedIn());
    }
}