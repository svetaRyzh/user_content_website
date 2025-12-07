<?php

namespace Tests\Controllers;

use Tests\TestCase;
use AdminController;
use User;
use Mod;
use Game;
use Tag;

class AdminControllerTest extends TestCase
{
    protected $controller;
    protected $moderatorId;
    protected $authorId;
    protected $gameId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->controller = new AdminController();
        $this->moderatorId = $this->createTestUser('mod@example.com', 'password123', 'Moderator', 'moderator');
        $this->authorId = $this->createTestUser('author@example.com', 'password123', 'Author', 'author');
        $this->gameId = $this->createTestGame();
    }

    public function testDashboardWithoutAuth()
    {
        $_SESSION = [];
        
        try {
            $this->controller->dashboard();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Доступ запрещен', $_SESSION['error']);
    }

    public function testDashboardAsAuthor()
    {
        $this->loginUser($this->authorId, 'author');
        
        try {
            $this->controller->dashboard();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Доступ запрещен', $_SESSION['error']);
    }

    public function testDashboardAsModerator()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        // Создаем тестовые данные
        $this->createTestMod($this->authorId, $this->gameId, 'pending');
        $this->createTestMod($this->authorId, $this->gameId, 'approved');
        
        ob_start();
        try {
            $this->controller->dashboard();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testModerationAsModerator()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $mod1 = $this->createTestMod($this->authorId, $this->gameId, 'pending', 'Pending Mod 1');
        $mod2 = $this->createTestMod($this->authorId, $this->gameId, 'pending', 'Pending Mod 2');
        
        ob_start();
        try {
            $this->controller->moderation();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testApprove()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $modId = $this->createTestMod($this->authorId, $this->gameId, 'pending');
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->approve();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $mod = Mod::find($modId);
        $this->assertEquals('approved', $mod['status']);
        $this->assertEquals('Публикация одобрена', $_SESSION['success']);
    }

    public function testReject()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $modId = $this->createTestMod($this->authorId, $this->gameId, 'pending');
        
        $_GET = ['id' => $modId];
        
        try {
            $this->controller->reject();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $mod = Mod::find($modId);
        $this->assertEquals('rejected', $mod['status']);
        $this->assertEquals('Публикация отклонена', $_SESSION['success']);
    }

    public function testTagsAsModerator()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $tag1 = $this->createTestTag('Tag 1');
        $tag2 = $this->createTestTag('Tag 2');
        
        ob_start();
        try {
            $this->controller->tags();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testTagsCreate()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $_POST = ['name' => 'New Tag'];
        
        try {
            $this->controller->tagsCreate();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $tags = Tag::all();
        $this->assertCount(1, $tags);
        $this->assertEquals('New Tag', $tags[0]['name']);
        $this->assertEquals('Тег создан', $_SESSION['success']);
    }

    public function testTagsCreateWithEmptyName()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $_POST = ['name' => ''];
        
        try {
            $this->controller->tagsCreate();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Введите название тега', $_SESSION['error']);
    }

    public function testTagsDelete()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $tagId = $this->createTestTag('Tag to Delete');
        
        $_GET = ['id' => $tagId];
        
        try {
            $this->controller->tagsDelete();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $tag = Tag::find($tagId);
        $this->assertFalse($tag);
        $this->assertEquals('Тег удален', $_SESSION['success']);
    }

    public function testGamesAsModerator()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $game1 = $this->createTestGame('Game 1');
        $game2 = $this->createTestGame('Game 2');
        
        ob_start();
        try {
            $this->controller->games();
        } catch (\Exception $e) {
            // Ожидаем загрузку view
        }
        ob_get_clean();
        
        $this->assertEmpty($_SESSION['error'] ?? null);
    }

    public function testGamesCreate()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $gamesBefore = Game::all();
        $countBefore = count($gamesBefore);
        
        $_POST = [
            'title' => 'New Game',
            'description' => 'Game Description'
        ];
        
        try {
            $this->controller->gamesCreate();
        } catch (\Exception $e) {
        }
        
        $games = Game::all();
        $this->assertCount($countBefore + 1, $games);
        $newGame = array_filter($games, function($g) {
            return $g['title'] === 'New Game';
        });
        $this->assertCount(1, $newGame);
        $this->assertEquals('Игра добавлена', $_SESSION['success']);
    }

    public function testGamesCreateWithEmptyTitle()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $_POST = [
            'title' => '',
            'description' => 'Game Description'
        ];
        
        try {
            $this->controller->gamesCreate();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $this->assertEquals('Введите название игры', $_SESSION['error']);
    }

    public function testGamesDelete()
    {
        $this->loginUser($this->moderatorId, 'moderator');
        
        $gameId = $this->createTestGame('Game to Delete');
        
        $_GET = ['id' => $gameId];
        
        try {
            $this->controller->gamesDelete();
        } catch (\Exception $e) {
            // Ожидаем редирект
        }
        
        $game = Game::find($gameId);
        $this->assertFalse($game);
        $this->assertEquals('Игра удалена', $_SESSION['success']);
    }

}


