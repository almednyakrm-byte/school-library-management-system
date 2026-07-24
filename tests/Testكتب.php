<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use PDO;

class Testكتب extends TestCase
{
    private $pdo;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetكتب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM كتب')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'title' => 'كتاب1'],
                ['id' => 2, 'title' => 'كتاب2'],
            ]);

        $كتبController = new كتبController($this->pdo);
        $result = $كتبController->getكتب($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals([
            ['id' => 1, 'title' => 'كتاب1'],
            ['id' => 2, 'title' => 'كتاب2'],
        ], json_decode($result->getBody()->getContents(), true));
    }

    public function testPostكتب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO كتب (title) VALUES (:title)')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':title', 'كتاب3');

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['title' => 'كتاب3']);

        $كتبController = new كتبController($this->pdo);
        $result = $كتبController->postكتب($this->request, $this->response);

        $this->assertEquals(201, $result->getStatusCode());
        $this->assertEquals(['message' => 'كتاب created successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testPutكتب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE كتب SET title = :title WHERE id = :id')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':title', 'كتاب1 updated');

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getParsedBody')
            ->willReturn(['id' => 1, 'title' => 'كتاب1 updated']);

        $كتبController = new كتبController($this->pdo);
        $result = $كتبController->putكتب($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'كتاب updated successfully'], json_decode($result->getBody()->getContents(), true));
    }

    public function testDeleteكتب()
    {
        $stmt = $this->createMock(PDOStatement::class);
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM كتب WHERE id = :id')
            ->willReturn($stmt);

        $stmt->expects($this->once())
            ->method('bindParam')
            ->with(':id', 1);

        $stmt->expects($this->once())
            ->method('execute')
            ->willReturn(true);

        $this->request->expects($this->once())
            ->method('getAttribute')
            ->with('id')
            ->willReturn(1);

        $كتبController = new كتبController($this->pdo);
        $result = $كتبController->deleteكتب($this->request, $this->response);

        $this->assertEquals(200, $result->getStatusCode());
        $this->assertEquals(['message' => 'كتاب deleted successfully'], json_decode($result->getBody()->getContents(), true));
    }
}