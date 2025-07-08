<?php

namespace App\Tests\User\Query\Collection\Handler;

use App\DTO\User;
use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandler;
use App\User\Query\Collection\Handler\GetSegregatedUsersQueryHandlerDecorator;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class GetSegregatedUsersQueryHandlerDecoratorTest extends TestCase
{
    public function testHandleReturnsCachedData(): void
    {
        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('ADMIN');

        $expectedUsers = [new User('admin', 'admin@sqli.com', 'admin')];

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $innerHandler->expects($this->once())
            ->method('handle')
            ->with($query)
            ->willReturn($expectedUsers);

        $cacheItem = $this->createMock(ItemInterface::class);
        $cacheItem->expects($this->once())
            ->method('expiresAfter')->with(86400);

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->with('ldap_group_ADMIN')
            ->willReturnCallback(function ($key, $callback) use ($cacheItem) {
                return $callback($cacheItem);
            });

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->exactly(2))->method('info');

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);

        $result = $decorator->handle($query);

        $this->assertSame($expectedUsers, $result);
    }

    public function testHandleReturnsDataFromCache(): void
    {
        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('ADMIN');

        $expectedUsers = [new User('admin', 'admin@sqli.com', 'admin')];

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $innerHandler->expects($this->never())->method('handle');

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->with('ldap_group_ADMIN')
            ->willReturn($expectedUsers); // directement du cache

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('info');

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);

        $result = $decorator->handle($query);

        $this->assertSame($expectedUsers, $result);
    }

    public function testHandleThrowsExceptionIfInnerFails(): void
    {
        $this->expectException(\RuntimeException::class);

        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('ADMIN');

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $innerHandler->method('handle')->willThrowException(new \RuntimeException('LDAP error'));

        $cacheItem = $this->createMock(ItemInterface::class);
        $cacheItem->expects($this->once())->method('expiresAfter')->with(86400);

        $cache = $this->createMock(CacheInterface::class);
        $cache->method('get')->willReturnCallback(function ($key, $callback) use ($cacheItem) {
            return $callback($cacheItem); // ça va lancer l'erreur
        });

        $logger = $this->createMock(LoggerInterface::class);

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);
        $decorator->handle($query);
    }
}
