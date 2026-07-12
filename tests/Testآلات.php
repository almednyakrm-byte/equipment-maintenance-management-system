<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\AlatController;
use App\Repository\AlatRepository;
use App\Entity\Alat;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestAlat extends TestCase
{
    private $alatController;
    private $alatRepository;
    private $entityManager;
    private $router;
    private $requestStack;

    protected function setUp(): void
    {
        $this->alatRepository = $this->createMock(AlatRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->router = $this->createMock(RouterInterface::class);
        $this->requestStack = $this->createMock(RequestStack::class);

        $this->alatController = new AlatController(
            $this->alatRepository,
            $this->entityManager,
            $this->router,
            $this->requestStack
        );
    }

    public function testGetAlat(): void
    {
        $alat = new Alat();
        $alat->setId(1);
        $alat->setName('alat1');

        $this->alatRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$alat]);

        $response = $this->alatController->getAlat();

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode([$alat]), $response->getContent());
    }

    public function testPostAlat(): void
    {
        $alat = new Alat();
        $alat->setName('alat1');

        $this->alatRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($alat));

        $request = new Request();
        $request->request->set('name', 'alat1');

        $response = $this->alatController->postAlat($request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
    }

    public function testPutAlat(): void
    {
        $alat = new Alat();
        $alat->setId(1);
        $alat->setName('alat1');

        $this->alatRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($alat);

        $this->alatRepository->expects($this->once())
            ->method('save')
            ->with($this->equalTo($alat));

        $request = new Request();
        $request->request->set('name', 'alat2');

        $response = $this->alatController->putAlat(1, $request);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
    }

    public function testDeleteAlat(): void
    {
        $alat = new Alat();
        $alat->setId(1);

        $this->alatRepository->expects($this->once())
            ->method('find')
            ->with($this->equalTo(1))
            ->willReturn($alat);

        $this->alatRepository->expects($this->once())
            ->method('remove')
            ->with($this->equalTo($alat));

        $response = $this->alatController->deleteAlat(1);

        $this->assertInstanceOf(JsonResponse::class, $response);
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


This test file uses PHPUnit to test the CRUD API operations on the 'آلات' module. It uses mocked PDO statements to simulate the database interactions. The tests cover the GET, POST, PUT, and DELETE requests.