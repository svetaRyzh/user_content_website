<?php

namespace Tests\Models;

use Tests\TestCase;
use User;

class UserTest extends TestCase
{
    public function testFindByEmail()
    {
        $userId = $this->createTestUser('test@example.com', 'password123', 'TestUser');
        
        $user = User::findByEmail('test@example.com');
        
        $this->assertNotFalse($user);
        $this->assertEquals('test@example.com', $user['email']);
        $this->assertEquals('TestUser', $user['username']);
    }

    public function testFindByEmailNotFound()
    {
        $user = User::findByEmail('nonexistent@example.com');
        $this->assertFalse($user);
    }

    public function testFindById()
    {
        $userId = $this->createTestUser('test@example.com', 'password123', 'TestUser');
        
        $user = User::findById($userId);
        
        $this->assertNotFalse($user);
        $this->assertEquals($userId, $user['id']);
        $this->assertEquals('test@example.com', $user['email']);
    }

    public function testCreate()
    {
        $result = User::create('newuser@example.com', password_hash('password123', PASSWORD_DEFAULT), 'NewUser');
        
        $this->assertTrue($result);
        
        $user = User::findByEmail('newuser@example.com');
        $this->assertNotFalse($user);
        $this->assertEquals('NewUser', $user['username']);
        $this->assertEquals('author', $user['role']);
    }

    public function testCreateDuplicateEmail()
    {
        $this->createTestUser('duplicate@example.com');
        
        $result = User::create('duplicate@example.com', password_hash('password123', PASSWORD_DEFAULT), 'AnotherUser');
        
        $this->assertFalse($result);
    }

    public function testIsModerator()
    {
        $authorId = $this->createTestUser('author@example.com', 'password123', 'Author', 'author');
        $moderatorId = $this->createTestUser('mod@example.com', 'password123', 'Moderator', 'moderator');
        
        $this->assertFalse(User::isModerator($authorId));
        $this->assertTrue(User::isModerator($moderatorId));
    }

    public function testUpdateRole()
    {
        $userId = $this->createTestUser('user@example.com', 'password123', 'User', 'author');
        
        $result = User::updateRole($userId, 'moderator');
        
        $this->assertTrue($result);
        
        $user = User::findById($userId);
        $this->assertEquals('moderator', $user['role']);
    }

    public function testUpdateRoleInvalidRole()
    {
        $userId = $this->createTestUser();
        
        $result = User::updateRole($userId, 'invalid_role');
        
        $this->assertFalse($result);
    }

    public function testUpdateRoleByEmail()
    {
        $this->createTestUser('user@example.com', 'password123', 'User', 'author');
        
        $result = User::updateRoleByEmail('user@example.com', 'moderator');
        
        $this->assertTrue($result);
        
        $user = User::findByEmail('user@example.com');
        $this->assertEquals('moderator', $user['role']);
    }

    public function testCreateRememberToken()
    {
        $userId = $this->createTestUser();
        
        $token = User::createRememberToken($userId);
        
        $this->assertNotEmpty($token);
        $this->assertEquals(64, strlen($token)); // 32 bytes = 64 hex chars
        
        // Проверяем, что токен сохранен в БД
        $db = \Database::getInstance();
        $result = $db->query(
            "SELECT * FROM remember_tokens WHERE token = ?",
            [$token]
        )->fetch(\PDO::FETCH_ASSOC);
        
        $this->assertNotFalse($result);
        $this->assertEquals($userId, $result['user_id']);
    }

    public function testFindUserByRememberToken()
    {
        $userId = $this->createTestUser();
        $token = User::createRememberToken($userId);
        
        $user = User::findUserByRememberToken($token);
        
        $this->assertNotFalse($user);
        $this->assertEquals($userId, $user['id']);
    }

    public function testFindUserByRememberTokenExpired()
    {
        $userId = $this->createTestUser();
        $db = \Database::getInstance();
        
        // Создаем токен с истекшим сроком
        $expiredToken = bin2hex(random_bytes(32));
        $db->query(
            "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, DATE_SUB(NOW(), INTERVAL 1 DAY))",
            [$userId, $expiredToken]
        );
        
        $user = User::findUserByRememberToken($expiredToken);
        
        $this->assertFalse($user);
    }

    public function testDeleteRememberToken()
    {
        $userId = $this->createTestUser();
        $token = User::createRememberToken($userId);
        
        User::deleteRememberToken($token);
        
        $user = User::findUserByRememberToken($token);
        $this->assertFalse($user);
    }

    public function testDeleteAllRememberTokens()
    {
        $userId = $this->createTestUser();
        $token1 = User::createRememberToken($userId);
        $token2 = User::createRememberToken($userId);
        
        User::deleteAllRememberTokens($userId);
        
        $user1 = User::findUserByRememberToken($token1);
        $user2 = User::findUserByRememberToken($token2);
        
        $this->assertFalse($user1);
        $this->assertFalse($user2);
    }

    public function testCleanupExpiredTokens()
    {
        $userId = $this->createTestUser();
        $db = \Database::getInstance();
        
        // Создаем валидный токен
        $validToken = User::createRememberToken($userId);
        
        // Создаем истекший токен
        $expiredToken = bin2hex(random_bytes(32));
        $db->query(
            "INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, DATE_SUB(NOW(), INTERVAL 1 DAY))",
            [$userId, $expiredToken]
        );
        
        User::cleanupExpiredTokens();
        
        // Валидный токен должен остаться
        $user = User::findUserByRememberToken($validToken);
        $this->assertNotFalse($user);
        
        // Истекший токен должен быть удален
        $expiredUser = User::findUserByRememberToken($expiredToken);
        $this->assertFalse($expiredUser);
    }
}


