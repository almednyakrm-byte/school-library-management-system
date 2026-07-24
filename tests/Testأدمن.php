<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use App\Controller\AdmenController;
use App\Repository\AdmenRepository;
use App\Entity\Admen;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;
use Doctrine\ORM\OptimisticLockException;

class TestAdmen extends TestCase
{
    private $controller;
    private $repository;
    private $entityManager;
    private $request;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(AdmenRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->request = $this->createMock(Request::class);
        $this->controller = new AdmenController($this->repository, $this->entityManager);
    }

    public function testGetAllAdmen()
    {
        $admen = new Admen();
        $admen->setId(1);
        $admen->setName('Admen 1');
        $admen->setEmail('admen1@example.com');

        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([$admen]);

        $response = $this->controller->getAllAdmen($this->request);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testGetAdmenById()
    {
        $admen = new Admen();
        $admen->setId(1);
        $admen->setName('Admen 1');
        $admen->setEmail('admen1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($admen);

        $response = $this->controller->getAdmenById($this->request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testCreateAdmen()
    {
        $admen = new Admen();
        $admen->setName('Admen 1');
        $admen->setEmail('admen1@example.com');

        $this->repository->expects($this->once())
            ->method('save')
            ->with($admen);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($admen);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Admen 1', 'email' => 'admen1@example.com']);

        $response = $this->controller->createAdmen($this->request);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testUpdateAdmen()
    {
        $admen = new Admen();
        $admen->setId(1);
        $admen->setName('Admen 1');
        $admen->setEmail('admen1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($admen);

        $this->repository->expects($this->once())
            ->method('save')
            ->with($admen);

        $this->entityManager->expects($this->once())
            ->method('persist')
            ->with($admen);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $this->request->expects($this->once())
            ->method('request')
            ->willReturn(['name' => 'Admen 1', 'email' => 'admen1@example.com']);

        $response = $this->controller->updateAdmen($this->request, 1);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals('application/json', $response->headers->get('Content-Type'));
    }

    public function testDeleteAdmen()
    {
        $admen = new Admen();
        $admen->setId(1);
        $admen->setName('Admen 1');
        $admen->setEmail('admen1@example.com');

        $this->repository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($admen);

        $this->repository->expects($this->once())
            ->method('remove')
            ->with($admen);

        $this->entityManager->expects($this->once())
            ->method('flush')
            ->willReturn(null);

        $response = $this->controller->deleteAdmen($this->request, 1);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}