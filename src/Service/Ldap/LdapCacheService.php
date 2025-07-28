<?php

namespace App\Service\Ldap;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\Cache\CacheInterface;

class LdapCacheService
{
    public function __construct(
        #[Autowire(service: 'app.cache.apcu')]
        private CacheInterface $ldapCache,
    ) {
    }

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
