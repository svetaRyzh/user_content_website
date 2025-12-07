<?php

namespace Tests\Models;

use Tests\TestCase;
use Mod;

class ModTest extends TestCase
{
    protected $userId;
    protected $gameId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userId = $this->createTestUser();
        $this->gameId = $this->createTestGame();
    }

    public function testCreate()
    {
        $modId = Mod::create(
            'Test Mod',
            'Test Description',
            $this->gameId,
            '1.0',
            'test.zip',
            $this->userId,
            []
        );
        
        $this->assertIsInt($modId);
        $this->assertGreaterThan(0, $modId);
        
        $mod = Mod::find($modId);
        $this->assertNotFalse($mod);
        $this->assertEquals('Test Mod', $mod['title']);
        $this->assertEquals('pending', $mod['status']);
    }

    public function testCreateWithTags()
    {
        $tag1 = $this->createTestTag('Tag1');
        $tag2 = $this->createTestTag('Tag2');
        
        $modId = Mod::create(
            'Test Mod',
            'Test Description',
            $this->gameId,
            '1.0',
            'test.zip',
            $this->userId,
            [$tag1, $tag2]
        );
        
        $tags = Mod::getTags($modId);
        $this->assertCount(2, $tags);
        $this->assertEquals('Tag1', $tags[0]['name']);
        $this->assertEquals('Tag2', $tags[1]['name']);
    }

    public function testFind()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $mod = Mod::find($modId);
        
        $this->assertNotFalse($mod);
        $this->assertEquals($modId, $mod['id']);
        $this->assertArrayHasKey('game_name', $mod);
        $this->assertArrayHasKey('author_name', $mod);
        $this->assertArrayHasKey('rating', $mod);
        $this->assertArrayHasKey('tags', $mod);
    }

    public function testGetAllFiltered()
    {
        $mod1 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'First Mod');
        $mod2 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Second Mod');
        $mod3 = $this->createTestMod($this->userId, $this->gameId, 'pending', 'Pending Mod');
        
        // Тест без фильтров
        $mods = Mod::getAllFiltered([]);
        $this->assertCount(2, $mods); // Только approved
        
        // Тест с поиском
        $mods = Mod::getAllFiltered(['search' => 'First']);
        $this->assertCount(1, $mods);
        $this->assertEquals('First Mod', $mods[0]['title']);
        
        // Тест с фильтром по игре
        $game2 = $this->createTestGame('Game 2');
        $mod4 = $this->createTestMod($this->userId, $game2, 'approved', 'Mod for Game 2');
        
        $mods = Mod::getAllFiltered(['game_id' => $game2]);
        $this->assertCount(1, $mods);
        $this->assertEquals('Mod for Game 2', $mods[0]['title']);
    }

    public function testGetAllFilteredByTag()
    {
        $tag1 = $this->createTestTag('Action');
        $tag2 = $this->createTestTag('Adventure');
        
        $mod1 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Action Mod');
        $mod2 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Adventure Mod');
        
        // Добавляем теги
        $db = \Database::getInstance();
        $db->query("INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)", [$mod1, $tag1]);
        $db->query("INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)", [$mod2, $tag2]);
        
        $mods = Mod::getAllFiltered(['tag_id' => $tag1]);
        $this->assertCount(1, $mods);
        $this->assertEquals('Action Mod', $mods[0]['title']);
    }

    public function testGetAverageRating()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $user2 = $this->createTestUser('user2@example.com');
        $user3 = $this->createTestUser('user3@example.com');
        
        Mod::setRating($modId, $this->userId, 5);
        Mod::setRating($modId, $user2, 4);
        Mod::setRating($modId, $user3, 3);
        
        $rating = Mod::getAverageRating($modId);
        $this->assertEquals(4.0, $rating); // (5+4+3)/3 = 4
    }

    public function testGetAverageRatingNoRatings()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $rating = Mod::getAverageRating($modId);
        $this->assertEquals(0, $rating);
    }

    public function testSetRating()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        Mod::setRating($modId, $this->userId, 5);
        
        $rating = Mod::getUserRating($modId, $this->userId);
        $this->assertEquals(5, $rating);
    }

    public function testSetRatingUpdate()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        Mod::setRating($modId, $this->userId, 3);
        Mod::setRating($modId, $this->userId, 5);
        
        $rating = Mod::getUserRating($modId, $this->userId);
        $this->assertEquals(5, $rating);
    }

    public function testGetUserRating()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $rating = Mod::getUserRating($modId, $this->userId);
        $this->assertNull($rating);
        
        Mod::setRating($modId, $this->userId, 4);
        
        $rating = Mod::getUserRating($modId, $this->userId);
        $this->assertEquals(4, $rating);
    }

    public function testGetTags()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $tag1 = $this->createTestTag('Tag1');
        $tag2 = $this->createTestTag('Tag2');
        
        $db = \Database::getInstance();
        $db->query("INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)", [$modId, $tag1]);
        $db->query("INSERT INTO mod_tags (mod_id, tag_id) VALUES (?, ?)", [$modId, $tag2]);
        
        $tags = Mod::getTags($modId);
        $this->assertCount(2, $tags);
    }

    public function testAddScreenshot()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        Mod::addScreenshot($modId, 'screenshot1.png');
        
        $screenshots = Mod::getScreenshots($modId);
        $this->assertCount(1, $screenshots);
        $this->assertEquals('screenshot1.png', $screenshots[0]);
    }

    public function testGetScreenshots()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        Mod::addScreenshot($modId, 'screenshot1.png');
        Mod::addScreenshot($modId, 'screenshot2.png');
        
        $screenshots = Mod::getScreenshots($modId);
        $this->assertCount(2, $screenshots);
    }

    public function testAddComment()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        Mod::addComment($modId, $this->userId, 'Great mod!');
        
        $comments = Mod::getComments($modId);
        $this->assertCount(1, $comments);
        $this->assertEquals('Great mod!', $comments[0]['text']);
    }

    public function testGetComments()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $user2 = $this->createTestUser('user2@example.com');
        
        Mod::addComment($modId, $this->userId, 'First comment');
        Mod::addComment($modId, $user2, 'Second comment');
        
        $comments = Mod::getComments($modId);
        $this->assertCount(2, $comments);
        // Комментарии должны быть отсортированы по дате (новые первыми)
        $this->assertEquals('Second comment', $comments[0]['text']);
    }

    public function testGetPending()
    {
        $mod1 = $this->createTestMod($this->userId, $this->gameId, 'pending', 'Pending Mod 1');
        $mod2 = $this->createTestMod($this->userId, $this->gameId, 'pending', 'Pending Mod 2');
        $mod3 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'Approved Mod');
        
        $pending = Mod::getPending();
        
        $this->assertCount(2, $pending);
        $this->assertEquals('pending', $pending[0]['status']);
        $this->assertEquals('pending', $pending[1]['status']);
    }

    public function testSetStatus()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'pending');
        
        Mod::setStatus($modId, 'approved');
        
        $mod = Mod::find($modId);
        $this->assertEquals('approved', $mod['status']);
    }

    public function testUpdate()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $tag1 = $this->createTestTag('Tag1');
        $tag2 = $this->createTestTag('Tag2');
        
        Mod::update($modId, 'Updated Title', 'Updated Description', $this->gameId, '2.0', [$tag1, $tag2]);
        
        $mod = Mod::find($modId);
        $this->assertEquals('Updated Title', $mod['title']);
        $this->assertEquals('Updated Description', $mod['description']);
        $this->assertEquals('2.0', $mod['version']);
        
        $tags = Mod::getTags($modId);
        $this->assertCount(2, $tags);
    }

    public function testDelete()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        
        $result = Mod::delete($modId, $this->userId);
        
        $this->assertTrue($result);
        
        $mod = Mod::find($modId);
        $this->assertFalse($mod);
    }

    public function testDeleteByOtherUser()
    {
        $modId = $this->createTestMod($this->userId, $this->gameId, 'approved');
        $otherUserId = $this->createTestUser('other@example.com');
        
        $result = Mod::delete($modId, $otherUserId);
        
        $this->assertFalse($result);
        
        $mod = Mod::find($modId);
        $this->assertNotFalse($mod); // Мод должен остаться
    }

    public function testGetByUser()
    {
        $user2 = $this->createTestUser('user2@example.com');
        
        $mod1 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'My Mod 1');
        $mod2 = $this->createTestMod($this->userId, $this->gameId, 'approved', 'My Mod 2');
        $mod3 = $this->createTestMod($user2, $this->gameId, 'approved', 'Other Mod');
        
        $mods = Mod::getByUser($this->userId);
        
        $this->assertCount(2, $mods);
        $this->assertEquals('My Mod 2', $mods[0]['title']); // Сортировка по дате (новые первыми)
        $this->assertEquals('My Mod 1', $mods[1]['title']);
    }
}


