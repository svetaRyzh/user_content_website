<?php

namespace Tests\Models;

use Tests\TestCase;
use Tag;

class TagTest extends TestCase
{
    public function testAll()
    {
        $tag1 = $this->createTestTag('Tag A');
        $tag2 = $this->createTestTag('Tag B');
        $tag3 = $this->createTestTag('Tag C');
        
        $tags = Tag::all();
        
        $this->assertCount(3, $tags);
        // Проверяем сортировку по названию
        $this->assertEquals('Tag A', $tags[0]['name']);
        $this->assertEquals('Tag B', $tags[1]['name']);
        $this->assertEquals('Tag C', $tags[2]['name']);
    }

    public function testFind()
    {
        $tagId = $this->createTestTag('Test Tag');
        
        $tag = Tag::find($tagId);
        
        $this->assertNotFalse($tag);
        $this->assertEquals($tagId, $tag['id']);
        $this->assertEquals('Test Tag', $tag['name']);
    }

    public function testFindNotFound()
    {
        $tag = Tag::find(99999);
        $this->assertFalse($tag);
    }

    public function testCreate()
    {
        $tagId = Tag::create('New Tag');
        
        $this->assertIsInt($tagId);
        $this->assertGreaterThan(0, $tagId);
        
        $tag = Tag::find($tagId);
        $this->assertNotFalse($tag);
        $this->assertEquals('New Tag', $tag['name']);
    }

    public function testCreateDuplicate()
    {
        $tagId1 = Tag::create('Duplicate Tag');
        $tagId2 = Tag::create('Duplicate Tag');
        
        // Должен вернуть существующий ID
        $this->assertEquals($tagId1, $tagId2);
        
        $tags = Tag::all();
        $this->assertCount(1, $tags); // Должен быть только один тег
    }

    public function testUpdate()
    {
        $tagId = $this->createTestTag('Old Name');
        
        Tag::update($tagId, 'New Name');
        
        $tag = Tag::find($tagId);
        $this->assertEquals('New Name', $tag['name']);
    }

    public function testDelete()
    {
        $tagId = $this->createTestTag('Test Tag');
        
        Tag::delete($tagId);
        
        $tag = Tag::find($tagId);
        $this->assertFalse($tag);
    }
}


