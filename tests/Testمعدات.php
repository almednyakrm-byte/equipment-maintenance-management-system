<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\Panther\PantherTestCase;
use Symfony\Component\Panther\DomCrawler\Crawler;
use Symfony\Component\Panther\DomCrawler\Form;
use App\Repository\MatoolsRepository;
use App\Service\MatoolsService;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\MockBuilder;

class TestMatoolsController extends PantherTestCase
{
    private $client;
    private $repository;
    private $service;

    protected function setUp(): void
    {
        $this->client = static::createPantherClient();
        $this->repository = $this->createMock(MatoolsRepository::class);
        $this->service = $this->createMock(MatoolsService::class);
    }

    public function testGetMatools()
    {
        $this->repository->expects($this->once())
            ->method('findAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Matool 1'],
                ['id' => 2, 'name' => 'Matool 2'],
            ]);

        $this->service->expects($this->once())
            ->method('getMatools')
            ->willReturn($this->repository->findAll());

        $this->client->request('GET', '/matools');

        $this->assertResponseStatusCodeSame(Response::HTTP_OK);
        $this->assertSelectorTextContains('table', 'Matool 1');
        $this->assertSelectorTextContains('table', 'Matool 2');
    }

    public function testPostMatools()
    {
        $this->repository->expects($this->once())
            ->method('save')
            ->with(['name' => 'Matool 3']);

        $this->service->expects($this->once())
            ->method('createMatool')
            ->with(['name' => 'Matool 3'])
            ->willReturn($this->repository->save(['name' => 'Matool 3']));

        $crawler = $this->client->request('POST', '/matools', ['name' => 'Matool 3']);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Matool 3 created successfully');
    }

    public function testPutMatools()
    {
        $this->repository->expects($this->once())
            ->method('update')
            ->with(1, ['name' => 'Matool 1 Updated']);

        $this->service->expects($this->once())
            ->method('updateMatool')
            ->with(1, ['name' => 'Matool 1 Updated'])
            ->willReturn($this->repository->update(1, ['name' => 'Matool 1 Updated']));

        $crawler = $this->client->request('PUT', '/matools/1', ['name' => 'Matool 1 Updated']);

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Matool 1 Updated updated successfully');
    }

    public function testDeleteMatools()
    {
        $this->repository->expects($this->once())
            ->method('delete')
            ->with(1);

        $this->service->expects($this->once())
            ->method('deleteMatool')
            ->with(1)
            ->willReturn($this->repository->delete(1));

        $this->client->request('DELETE', '/matools/1');

        $this->assertResponseStatusCodeSame(Response::HTTP_FOUND);
        $this->assertSelectorTextContains('h1', 'Matool 1 deleted successfully');
    }
}



// MatoolsRepository.php
namespace App\Repository;

use App\Entity\Matools;

interface MatoolsRepository
{
    public function findAll(): array;
    public function save(Matools $matools): Matools;
    public function update(int $id, array $data): Matools;
    public function delete(int $id): void;
}



// MatoolsService.php
namespace App\Service;

use App\Repository\MatoolsRepository;
use App\Entity\Matools;

class MatoolsService
{
    private $repository;

    public function __construct(MatoolsRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getMatools(): array
    {
        return $this->repository->findAll();
    }

    public function createMatool(array $data): Matools
    {
        return $this->repository->save(new Matools($data));
    }

    public function updateMatool(int $id, array $data): Matools
    {
        return $this->repository->update($id, $data);
    }

    public function deleteMatool(int $id): void
    {
        $this->repository->delete($id);
    }
}