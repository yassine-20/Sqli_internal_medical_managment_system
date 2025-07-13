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
use Symfony\Component\Ldap\Exception\LdapException;

class GetSegregatedUsersQueryHandlerDecoratorTest extends TestCase
{
    public function testHandleReturnsCachedData(): void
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
            ->willReturn($expectedUsers);

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->never())->method('info');

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);

        $result = $decorator->handle($query);

        $this->assertSame($expectedUsers, $result);
    }

    public function testHandleCachesAndReturnsOnMiss(): void
    {
        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('DEV');

        $expectedUsers = [new User('dev1', 'dev1@sqli.com', 'dev')];

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $innerHandler->expects($this->once())
            ->method('handle')
            ->with($query)
            ->willReturn($expectedUsers);

        $cacheItem = $this->createMock(ItemInterface::class);
        $cacheItem->expects($this->once())->method('expiresAfter')->with(86400);

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->with('ldap_group_DEV')
            ->willReturnCallback(function ($key, $callback) use ($cacheItem) {
                return $callback($cacheItem);
            });

        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects($this->exactly(2))->method('info'); 
        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);

        $result = $decorator->handle($query);

        $this->assertSame($expectedUsers, $result);
    }

    public function testHandleThrowsOnExceptionFromHandler(): void
    {
        $this->expectException(\RuntimeException::class);

        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('FAIL');

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);
        $innerHandler->expects($this->once())
            ->method('handle')
            ->willThrowException(new \RuntimeException('Failure from LDAP handler'));

        $cacheItem = $this->createMock(ItemInterface::class);
        $cacheItem->expects($this->once())->method('expiresAfter')->with(86400);

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->willReturnCallback(function ($key, $callback) use ($cacheItem) {
                return $callback($cacheItem);
            });

        $logger = $this->createMock(LoggerInterface::class);

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);

        $decorator->handle($query);
    }

    public function testHandleThrowsOnLdapExceptionFromCache(): void
    {
        $this->expectException(LdapException::class);

        $query = $this->createMock(GetSegregatedUsersQueryInterface::class);
        $query->method('getGroupName')->willReturn('BROKEN');

        $innerHandler = $this->createMock(GetSegregatedUsersQueryHandler::class);

        $cache = $this->createMock(CacheInterface::class);
        $cache->expects($this->once())
            ->method('get')
            ->willThrowException(new LdapException('Cache failure'));

        $logger = $this->createMock(LoggerInterface::class);

        $decorator = new GetSegregatedUsersQueryHandlerDecorator($innerHandler, $cache, $logger);
        $decorator->handle($query);
    }
}
