<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمواد_إصلاح extends TestCase
{
    private $pdo;
    private $stmt;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->stmt = $this->createMock(PDOStatement::class);
    }

    public function testGetAll()
    {
        $this->pdo->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM مواد_إصلاح')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Material 1'],
                ['id' => 2, 'name' => 'Material 2'],
            ]);

        $result = $this->pdo->query('SELECT * FROM مواد_إصلاح')->fetchAll();
        $this->assertCount(2, $result);
    }

    public function testGetById()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM مواد_إصلاح WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->stmt->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Material 1']);

        $stmt = $this->pdo->prepare('SELECT * FROM مواد_إصلاح WHERE id = :id');
        $stmt->bindParam(':id', 1);
        $stmt->execute();
        $result = $stmt->fetch();
        $this->assertEquals(1, $result['id']);
    }

    public function testCreate()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO مواد_إصلاح (name) VALUES (:name)')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'New Material');

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->pdo->expects($this->once())
            ->method('lastInsertId')
            ->willReturn(3);

        $stmt = $this->pdo->prepare('INSERT INTO مواد_إصلاح (name) VALUES (:name)');
        $stmt->bindParam(':name', 'New Material');
        $stmt->execute();
        $id = $this->pdo->lastInsertId();
        $this->assertEquals(3, $id);
    }

    public function testUpdate()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE مواد_إصلاح SET name = :name WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':name', 'Updated Material');

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $stmt = $this->pdo->prepare('UPDATE مواد_إصلاح SET name = :name WHERE id = :id');
        $stmt->bindParam(':id', 1);
        $stmt->bindParam(':name', 'Updated Material');
        $stmt->execute();
        $this->assertTrue($stmt->execute());
    }

    public function testDelete()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM مواد_إصلاح WHERE id = :id')
            ->willReturn($this->stmt);

        $this->stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $this->stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $stmt = $this->pdo->prepare('DELETE FROM مواد_إصلاح WHERE id = :id');
        $stmt->bindParam(':id', 1);
        $stmt->execute();
        $this->assertTrue($stmt->execute());
    }
}