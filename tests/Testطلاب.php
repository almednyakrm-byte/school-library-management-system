<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\طلابController;
use App\Repository\طلابRepository;
use App\Entity\طلاب;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;

class Testطلاب extends TestCase
{
    private $controller;
    private $repository;
    private $router;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(طلابRepository::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->controller = new طلابController($this->repository, $this->router);
    }

    public function testGetAll()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);
        $this->router->expects($this->once())
            ->method('generate')
            ->willReturn('/api/طلاب');
        $response = $this->controller->getAll();
        $this->assertEquals($expectedResponse, $response);
    }

    public function testGetOne()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new طلاب());
        $response = $this->controller->getOne(1);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testCreate()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new طلاب());
        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['name' => 'John']));
        $response = $this->controller->create($request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testUpdate()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new طلاب());
        $this->repository->expects($this->once())
            ->method('save')
            ->with(new طلاب());
        $request = new Request([], [], ['CONTENT_TYPE' => 'application/json'], json_encode(['name' => 'John']));
        $response = $this->controller->update(1, $request);
        $this->assertEquals($expectedResponse, $response);
    }

    public function testDelete()
    {
        $expectedResponse = new JsonResponse(['data' => []]);
        $this->repository->expects($this->once())
            ->method('findOneBy')
            ->with(['id' => 1])
            ->willReturn(new طلاب());
        $this->repository->expects($this->once())
            ->method('remove')
            ->with(new طلاب());
        $response = $this->controller->delete(1);
        $this->assertEquals($expectedResponse, $response);
    }
}



// App\Controller\طلابController.php

namespace App\Controller;

use App\Repository\طلابRepository;
use App\Entity\طلاب;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;

class طلابController
{
    private $repository;
    private $router;

    public function __construct(طلابRepository $repository, RouterInterface $router)
    {
        $this->repository = $repository;
        $this->router = $router;
    }

    public function getAll()
    {
        $data = $this->repository->findAll();
        return new JsonResponse(['data' => $data]);
    }

    public function getOne($id)
    {
        $data = $this->repository->findOneBy(['id' => $id]);
        return new JsonResponse(['data' => $data]);
    }

    public function create(Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $student = new طلاب();
        $student->setName($data['name']);
        $this->repository->save($student);
        return new JsonResponse(['data' => $student]);
    }

    public function update($id, Request $request)
    {
        $data = json_decode($request->getContent(), true);
        $student = $this->repository->findOneBy(['id' => $id]);
        $student->setName($data['name']);
        $this->repository->save($student);
        return new JsonResponse(['data' => $student]);
    }

    public function delete($id)
    {
        $student = $this->repository->findOneBy(['id' => $id]);
        $this->repository->remove($student);
        return new JsonResponse(['data' => $student]);
    }
}



// App\Repository\طلابRepository.php

namespace App\Repository;

use App\Entity\طلاب;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class طلابRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, طلاب::class);
    }

    public function findAll()
    {
        return $this->findAll();
    }

    public function findOneBy(array $criteria, array $orderBy = null)
    {
        return $this->findOneBy($criteria);
    }

    public function save(طلاب $student)
    {
        $this->_em->persist($student);
        $this->_em->flush();
    }

    public function remove(طلاب $student)
    {
        $this->_em->remove($student);
        $this->_em->flush();
    }
}