<?php

namespace Tests\Models;

use Tests\TestCase;
use Game;

class GameTest extends TestCase
{
    public function testAll()
    {
        $game1 = $this->createTestGame('Game A');
        $game2 = $this->createTestGame('Game B');
        $game3 = $this->createTestGame('Game C');
        
        $games = Game::all();
        
        $this->assertCount(3, $games);
        // Проверяем сортировку по названию
        $this->assertEquals('Game A', $games[0]['title']);
        $this->assertEquals('Game B', $games[1]['title']);
        $this->assertEquals('Game C', $games[2]['title']);
    }

    public function testFind()
    {
        $gameId = $this->createTestGame('Test Game', 'Test Description');
        
        $game = Game::find($gameId);
        
        $this->assertNotFalse($game);
        $this->assertEquals($gameId, $game['id']);
        $this->assertEquals('Test Game', $game['title']);
        $this->assertEquals('Test Description', $game['description']);
    }

    public function testFindNotFound()
    {
        $game = Game::find(99999);
        $this->assertFalse($game);
    }

    public function testCreate()
    {
        $gameId = Game::create('New Game', 'New Description');
        
        $this->assertIsInt($gameId);
        $this->assertGreaterThan(0, $gameId);
        
        $game = Game::find($gameId);
        $this->assertNotFalse($game);
        $this->assertEquals('New Game', $game['title']);
        $this->assertEquals('New Description', $game['description']);
    }

    public function testCreateWithoutDescription()
    {
        $gameId = Game::create('New Game');
        
        $game = Game::find($gameId);
        $this->assertNotFalse($game);
        $this->assertEquals('New Game', $game['title']);
        $this->assertEmpty($game['description']);
    }

    public function testUpdate()
    {
        $gameId = $this->createTestGame('Old Title', 'Old Description');
        
        Game::update($gameId, 'New Title', 'New Description');
        
        $game = Game::find($gameId);
        $this->assertEquals('New Title', $game['title']);
        $this->assertEquals('New Description', $game['description']);
    }

    public function testDelete()
    {
        $gameId = $this->createTestGame('Test Game');
        
        Game::delete($gameId);
        
        $game = Game::find($gameId);
        $this->assertFalse($game);
    }
}


