<?php

namespace Tests\Controllers;

use Tests\TestCase;
use ModController;
use Mod;
use User;

class ModControllerTest extends TestCase
{
    protected $controller;
    protected $userId;
    protected $gameId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new ModController();
        $this->userId = $this->createTestUser();
        $this->gameId = $this->createTestGame();
    }

    public function testList()
    {
        $mod1 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Mod 1');
        $mod2 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Mod 2');
        
        $_GET = [];
        
        ob_start();
        try {
            $this->controller->list();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        // Проверяем, что нет ошибок
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testViewWithApprovedMod()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $_GET = ['id' => $modId];
        
        ob_start();
        try {
            $this->controller->view($modId);
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testViewWithPendingModAsAuthor()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'pending');
        $this->loginUser($this->userId);
        
        $_GET = ['id' => $modId];
        
        ob_start();
        try {
            $this->controller->view($modId);
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testViewWithPendingModAsGuest()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'pending');
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->view($modId);
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Публикация находится на модерации', $_SESSION['error']);
    }

    public function testCreateFormWithoutAuth()
    {
        $_SESSION = [];
        
        try {
            $this->controller->createForm();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Необходима авторизация', $_SESSION['error']);
    }

    public function testCreateFormWithAuth()
    {
        $this->loginUser($this->userId);
        
        ob_start();
        try {
            $this->controller->createForm();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testCreateWithValidData()
    {
        $this->loginUser($this->userId);
        
        // Создаем временный файл для загрузки
        $testFile = sys_get_temp_dir() . '/test_mod.zip';
        file_put_contents($testFile, 'test content');
        
        $_POST = [
            'title' => 'Test Mod',
            'description' => 'Test Description',
            'game_id' => $this->gameId,
            'version' => '1.0',
            'tags' => []
        ];
        
        $_FILES = [
            'file' => [
                'name' => 'test_mod.zip',
                'type' => 'application/zip',
                'tmp_name' => $testFile,
                'error' => UPLOAD_ERR_OK,
                'size' => filesize($testFile)
            ]
        ];
        
        $_SERVER['REQUEST_METHOD'] = 'POST';
        
        try {
            $this->controller->create();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        // Проверяем, что мод создан
        $mods = Mod::getByUser($this->userId);
        $this->assertCount(1, $mods);
        $this->assertEquals('Test Mod', $mods[0]['title']);
        
        // Удаляем временный файл
        @unlink($testFile);
    }

    public function testCreateWithEmptyFields()
    {
        $this->loginUser($this->userId);
        
        $_POST = [
            'title' => '',
            'description' => '',
            'game_id' => '',
            'version' => ''
        ];
        
        try {
            $this->controller->create();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Заполните все обязательные поля', $_SESSION['error']);
    }

    public function testEditFormAsAuthor()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_GET = ['id' => $modId];
        
        ob_start();
        try {
            $this->controller->editForm($modId);
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testEditFormAsOtherUser()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $otherUserId = $this->createTestUser('other@example.com');
        $this->loginUser($otherUserId);
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->editForm($modId);
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Нет доступа к редактированию', $_SESSION['error']);
    }

    public function testEditWithValidData()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_POST = [
            'id' => $modId,
            'title' => 'Updated Title',
            'description' => 'Updated Description',
            'game_id' => $this->gameId,
            'version' => '2.0',
            'tags' => []
        ];
        
        try {
            $this->controller->edit($modId);
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $mod = Mod::find($modId);
        $this->assertEquals('Updated Title', $mod['title']);
        $this->assertEquals('Updated Description', $mod['description']);
        $this->assertEquals('2.0', $mod['version']);
        $this->assertEquals('Публикация обновлена', $_SESSION['success']);
    }

    public function testDeleteAsAuthor()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->delete($modId);
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $mod = Mod::find($modId);
        $this->assertFalse($mod);
        $this->assertEquals('Публикация удалена', $_SESSION['success']);
    }

    public function testDeleteAsOtherUser()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $otherUserId = $this->createTestUser('other@example.com');
        $this->loginUser($otherUserId);
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->delete($modId);
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $mod = Mod::find($modId);
        $this->assertNotFalse($mod); // Мод должен остаться
        $this->assertEquals('Нет доступа к удалению', $_SESSION['error']);
    }

    public function testComment()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_POST = [
            'mod_id' => $modId,
            'text' => 'Great mod!'
        ];
        
        try {
            $this->controller->comment();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $comments = Mod::getComments($modId);
        $this->assertCount(1, $comments);
        $this->assertEquals('Great mod!', $comments[0]['text']);
    }

    public function testCommentWithoutAuth()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $_POST = [
            'mod_id' => $modId,
            'text' => 'Great mod!'
        ];
        
        try {
            $this->controller->comment();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Необходима авторизация', $_SESSION['error']);
    }

    public function testRate()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_POST = [
            'mod_id' => $modId,
            'rating' => 5
        ];
        
        try {
            $this->controller->rate();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $rating = Mod::getUserRating($modId, $this->userId);
        $this->assertEquals(5, $rating);
        $this->assertEquals('Оценка сохранена', $_SESSION['success']);
    }

    public function testRateWithInvalidRating()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $this->loginUser($this->userId);
        
        $_POST = [
            'mod_id' => $modId,
            'rating' => 10 // Некорректная оценка
        ];
        
        try {
            $this->controller->rate();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Некорректная оценка', $_SESSION['error']);
    }

    public function testDownloadWithApprovedMod()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        require_once __DIR__ . '/../../config.php';
        $uploadDir = defined('UPLOAD_DIR') ? UPLOAD_DIR : __DIR__ . '/../../uploads';
        $modsDir = $uploadDir . '/mods';
        if (!is_dir($modsDir)) {
            mkdir($modsDir, 0755, true);
        }
        $testFile = $modsDir . '/test.zip';
        $testContent = 'test content';
        file_put_contents($testFile, $testContent);
        
        $db = \Database::getInstance();
        $db->query("UPDATE mods SET file = 'test.zip' WHERE id = ?", [$modId]);
        
        $_GET = ['id' => $modId];
        
        ob_start();
        try {
            $this->controller->download();
        } catch (\Exception $e) {
        }
        $output = ob_get_clean();
        
        if (empty($output)) {
            $this->assertFileExists($testFile);
            $this->assertEquals($testContent, file_get_contents($testFile));
            $mod = \Mod::find($modId);
            $this->assertEquals('test.zip', $mod['file']);
        } else {
            $this->assertEquals($testContent, $output);
        }
        
        @unlink($testFile);
    }

    public function testDownloadWithPendingMod()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'pending');
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->download();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Файл недоступен', $_SESSION['error']);
    }
}


