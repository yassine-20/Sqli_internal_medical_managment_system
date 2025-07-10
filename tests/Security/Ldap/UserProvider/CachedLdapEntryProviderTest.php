<?php

declare(strict_types=1);

namespace App\Tests\Security\Ldap;

use App\Security\Ldap\CachedLdapEntryProvider;
use App\Security\Ldap\LdapEntryProviderInterface;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Exception\LdapException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final class CachedLdapEntryProviderTest extends TestCase
{
    private \PHPUnit\Framework\MockObject\MockObject&LoggerInterface $logger;
    private \PHPUnit\Framework\MockObject\MockObject&CacheInterface $cache;
    private \PHPUnit\Framework\MockObject\MockObject&LdapEntryProviderInterface $inner;
    private CachedLdapEntryProvider $provider;

    protected function setUp(): void
    {
        $this->logger = $this->createMock(LoggerInterface::class);
        $this->cache = $this->createMock(CacheInterface::class);
        $this->inner = $this->createMock(LdapEntryProviderInterface::class);
        $this->provider = new CachedLdapEntryProvider($this->inner, $this->cache, $this->logger);
    }

    public function testGetUserEntryReturnsFromCache(): void
    {
        $identifier = 'yassir';
        $entry = $this->createMock(Entry::class);

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->with('ldap_user_'.$identifier)
            ->willReturn($entry);

        $result = $this->provider->getUserEntry($identifier);

        $this->assertSame($entry, $result);
    }

    public function testGetUserEntryFetchesAndCachesOnMiss(): void
    {
        $identifier = 'yassir';
        $entry = $this->createMock(Entry::class);

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->with('ldap_user_'.$identifier, $this->callback(function ($callback) use ($identifier, $entry) {
                $item = $this->createMock(ItemInterface::class);
                $item->expects($this->once())->method('expiresAfter')->with(3600);

                $this->inner
                    ->expects($this->once())
                    ->method('getUserEntry')
                    ->with($identifier)
                    ->willReturn($entry);

                $callback($item); // exécute la closure

                return true;
            }))
            ->willReturn($entry);

        $result = $this->provider->getUserEntry($identifier);
        $this->assertSame($entry, $result);
    }

    public function testGetUserEntryThrowsOnLdapException(): void
    {
        $identifier = 'fail-user';

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->willThrowException(new LdapException('LDAP failed'));

        $this->expectException(LdapException::class);
        $this->provider->getUserEntry($identifier);
    }

    public function testGetUsersByGroupReturnsFromCache(): void
    {
        $group = 'dev';
        $entries = [$this->createMock(Entry::class)];

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->with('ldap_group_'.$group)
            ->willReturn($entries);

        $result = $this->provider->getUsersByGroup($group);
        $this->assertSame($entries, $result);
    }

    public function testGetUsersByGroupFetchesAndCachesOnMiss(): void
    {
        $group = 'dev';
        $entries = [$this->createMock(Entry::class)];

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->with('ldap_group_'.$group, $this->callback(function ($callback) use ($group, $entries) {
                $item = $this->createMock(ItemInterface::class);
                $item->expects($this->once())->method('expiresAfter')->with(3600);

                $this->inner
                    ->expects($this->once())
                    ->method('getUsersByGroup')
                    ->with($group)
                    ->willReturn($entries);

                $callback($item);

                return true;
            }))
            ->willReturn($entries);

        $result = $this->provider->getUsersByGroup($group);
        $this->assertSame($entries, $result);
    }

    public function testGetUsersByGroupThrowsOnLdapException(): void
    {
        $group = 'broken-group';

        $this->cache
            ->expects($this->once())
            ->method('get')
            ->willThrowException(new LdapException('LDAP failed'));

        $this->expectException(LdapException::class);
        $this->provider->getUsersByGroup($group);
    }
}
