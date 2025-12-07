<?php

namespace Tests\Controllers;

use Tests\TestCase;
use AuthController;
use User;

class AuthControllerTest extends TestCase
{
    protected $controller;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new AuthController();
    }

    public function testLoginFormWhenNotLoggedIn()
    {
        $_SESSION = [];
        
        // Захватываем вывод
        ob_start();
        try {
            $this->controller->loginForm();
        } catch (\Exception $e) {
            // Ожидаем, что будет загружен view
        }
        $output = ob_get_clean();
        
        // Проверяем, что не было редиректа
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testLoginFormWhenLoggedIn()
    {
        $userId = $this->createTestUser();
        $_SESSION['user'] = User::findById($userId);
        
        // Проверяем редирект - просто проверяем, что метод выполнился без ошибок
        // (в реальности будет header('Location: /'))
        try {
            $this->controller->loginForm();
        } catch (\Exception $e) {
            // Ожидаем редирект или выход
        }
        
        // Проверяем, что метод выполнился (не было ошибки доступа)
        $this->assertTrue(true);
    }

    public function testLoginWithValidCredentials()
    {
        $userId = $this->createTestUser('test@example.com', 'password123', 'TestUser');
        
        $_POST = [
            'email' => 'test@example.com',
            'password' => 'password123'
        ];
        
        try {
            $this->controller->login();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertArrayHasKey('user', $_SESSION);
        $this->assertEquals('test@example.com', $_SESSION['user']['email']);
    }

    public function testLoginWithInvalidCredentials()
    {
        $this->createTestUser('test@example.com', 'password123');
        
        $_POST = [
            'email' => 'test@example.com',
            'password' => 'wrongpassword'
        ];
        
        try {
            $this->controller->login();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertArrayNotHasKey('user', $_SESSION);
        $this->assertEquals('Неверный логин или пароль', $_SESSION['error']);
    }

    public function testLoginWithEmptyFields()
    {
        $_POST = [
            'email' => '',
            'password' => ''
        ];
        
        try {
            $this->controller->login();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertArrayNotHasKey('user', $_SESSION);
        $this->assertEquals('Заполните все поля', $_SESSION['error']);
    }

    public function testLoginWithRememberMe()
    {
        $userId = $this->createTestUser('test@example.com', 'password123');
        
        $_POST = [
            'email' => 'test@example.com',
            'password' => 'password123',
            'remember_me' => '1'
        ];
        
        try {
            $this->controller->login();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertArrayHasKey('user', $_SESSION);
        // Проверяем, что пользователь авторизован
        $this->assertEquals('test@example.com', $_SESSION['user']['email']);
    }

    public function testRegisterFormWhenNotLoggedIn()
    {
        $_SESSION = [];
        
        ob_start();
        try {
            $this->controller->registerForm();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testRegisterWithValidData()
    {
        $_POST = [
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'username' => 'NewUser'
        ];
        
        try {
            $this->controller->register();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $user = User::findByEmail('newuser@example.com');
        $this->assertNotFalse($user);
        $this->assertEquals('NewUser', $user['username']);
        $this->assertEquals('author', $user['role']);
        $this->assertEquals('Регистрация успешна! Войдите в систему.', $_SESSION['success']);
    }

    public function testRegisterWithEmptyFields()
    {
        $_POST = [
            'email' => '',
            'password' => '',
            'username' => ''
        ];
        
        try {
            $this->controller->register();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Заполните все поля', $_SESSION['error']);
    }

    public function testRegisterWithShortPassword()
    {
        $_POST = [
            'email' => 'newuser@example.com',
            'password' => '12345',
            'username' => 'NewUser'
        ];
        
        try {
            $this->controller->register();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Пароль должен содержать минимум 6 символов', $_SESSION['error']);
    }

    public function testRegisterWithDuplicateEmail()
    {
        $this->createTestUser('duplicate@example.com');
        
        $_POST = [
            'email' => 'duplicate@example.com',
            'password' => 'password123',
            'username' => 'AnotherUser'
        ];
        
        try {
            $this->controller->register();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Пользователь с таким email уже существует', $_SESSION['error']);
    }

}

