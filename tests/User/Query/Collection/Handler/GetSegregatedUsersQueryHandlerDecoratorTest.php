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
        // Arrange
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
            ->method('expiresAfter')
            ->with(86400);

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

        // Act
        $result = $decorator->handle($query);

        // Assert
        $this->assertSame($expectedUsers, $result);
    }
}
