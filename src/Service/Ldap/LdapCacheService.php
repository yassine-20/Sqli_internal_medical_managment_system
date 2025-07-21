<?php

namespace App\Service\Ldap;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class LdapCacheService
{
    public function __construct(
        private CacheInterface $ldapCache
    ) {}

    public function get(string $cacheKey, callable $callback, int $ttlSeconds = 3600): mixed
    {
        $item = $this->ldapCache->getItem($cacheKey);

        if ($item->isHit()) {
            return $item->get();
        }

        $value = $callback();
        $item->set($value)->expiresAfter($ttlSeconds);
        $this->ldapCache->save($item);

        return $value;
    }
}
