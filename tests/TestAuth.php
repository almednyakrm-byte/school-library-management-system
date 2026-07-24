<?php

namespace App\Tests;

use PHPUnit\Framework\TestCase;
use App\Auth\AuthService;
use App\Auth\AuthRepository;
use App\Auth\User;
use Mockery;
use Mockery\LegacyMockInterface;
use Mockery\MockInterface;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class TestAuth extends TestCase
{
    /**
     * @var LegacyMockInterface|MockInterface|SessionInterface
     */
    protected $session;

    /**
     * @var LegacyMockInterface|MockInterface|AuthRepository
     */
    protected $authRepository;

    /**
     * @var LegacyMockInterface|MockInterface|AuthService
     */
    protected $authService;

    protected function setUp(): void
    {
        $this->session = Mockery::mock(SessionInterface::class);
        $this->authRepository = Mockery::mock(AuthRepository::class);
        $this->authService = Mockery::mock(AuthService::class);
    }

    public function testLoginSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(true);

        $this->authService->login($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testLoginFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->authService->shouldReceive('login')->with($username, $password)->andReturn(false);

        $this->authService->login($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }

    public function testRegisterSuccess()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(null);
        $this->authRepository->shouldReceive('saveUser')->with(new User($username, $password))->andReturn(true);
        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(true);

        $this->authService->register($username, $password);

        $this->assertTrue($this->authService->isLoggedIn());
    }

    public function testRegisterFailure()
    {
        $username = 'testuser';
        $password = 'testpassword';

        $this->authRepository->shouldReceive('getUserByUsername')->with($username)->andReturn(new User($username, $password));
        $this->authRepository->shouldReceive('saveUser')->with(new User($username, $password))->andReturn(false);
        $this->authService->shouldReceive('register')->with($username, $password)->andReturn(false);

        $this->authService->register($username, $password);

        $this->assertFalse($this->authService->isLoggedIn());
    }
}


This test file covers the following scenarios:

- `testLoginSuccess`: Tests that a user can log in successfully.
- `testLoginFailure`: Tests that a user cannot log in with incorrect credentials.
- `testRegisterSuccess`: Tests that a user can register successfully.
- `testRegisterFailure`: Tests that a user cannot register with existing credentials.

Each test method uses the `Mockery` library to mock the `AuthRepository` and `AuthService` classes, allowing us to isolate the behavior of the `AuthService` class and test its interactions with the `AuthRepository` class.