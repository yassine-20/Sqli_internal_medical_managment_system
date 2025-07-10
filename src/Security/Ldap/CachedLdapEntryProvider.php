<?php

declare(strict_types=1);

namespace App\Security\Ldap;

use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Exception\LdapException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final readonly class CachedLdapEntryProvider implements LdapEntryProviderInterface
{
    private const USER_CACHE_PREFIX = 'ldap_user_';
    private const GROUP_CACHE_PREFIX = 'ldap_group_';
    private const TTL_SECONDS = 3600;

    public function __construct(
        private LdapEntryProviderInterface $inner,
        private CacheInterface $cache,
    ) {
    }

    public function getUserEntry(string $identifier): Entry
    {
        $cacheKey = self::USER_CACHE_PREFIX.strtolower($identifier);

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($identifier) {
                $item->expiresAfter(self::TTL_SECONDS);
                return $this->inner->getUserEntry($identifier);
            });
        } catch (LdapException $e) {
            throw $e;
        }
    }

    /**
     * @return Entry[]
     */
    public function getUsersByGroup(string $groupCn): array
    {
        $cacheKey = self::GROUP_CACHE_PREFIX.strtolower($groupCn);

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($groupCn) {
                $item->expiresAfter(self::TTL_SECONDS);
                return $this->inner->getUsersByGroup($groupCn);
            });
        } catch (LdapException $e) {
            throw $e;
        }
    }
}
