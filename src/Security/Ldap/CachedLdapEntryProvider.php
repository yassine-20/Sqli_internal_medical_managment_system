<?php

declare(strict_types=1);

namespace App\Security\Ldap;

use Psr\Log\LoggerInterface;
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
        private LoggerInterface $logger,
    ) {
    }

    public function getUserEntry(string $identifier): Entry
    {
        $cacheKey = self::USER_CACHE_PREFIX.strtolower($identifier);
        $this->logger->debug("🔍 Recherche utilisateur LDAP [{$identifier}] avec cache key [{$cacheKey}]");

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($identifier) {
                $item->expiresAfter(self::TTL_SECONDS);

                $this->logger->info("📡 Cache MISS → appel LDAP pour utilisateur [{$identifier}]");

                $entry = $this->inner->getUserEntry($identifier);

                $this->logger->debug("✅ Utilisateur LDAP [{$identifier}] trouvé : ".json_encode($entry->getAttributes()));

                return $entry;
            });
        } catch (LdapException $e) {
            $this->logger->error("❌ Échec de récupération LDAP pour l'utilisateur [{$identifier}]: {$e->getMessage()}");
            throw $e;
        }
    }

    /**
     * @return Entry[]
     */
    public function getUsersByGroup(string $groupCn): array
    {
        $cacheKey = self::GROUP_CACHE_PREFIX.strtolower($groupCn);
        $this->logger->debug("🔍 Recherche membres du groupe LDAP [{$groupCn}] avec cache key [{$cacheKey}]");

        try {
            return $this->cache->get($cacheKey, function (ItemInterface $item) use ($groupCn) {
                $item->expiresAfter(self::TTL_SECONDS);

                $this->logger->info("📡 Cache MISS → appel LDAP pour groupe [{$groupCn}]");

                $entries = $this->inner->getUsersByGroup($groupCn);

                $this->logger->debug("✅ Groupe LDAP [{$groupCn}] contient ".count($entries).' utilisateurs');

                return $entries;
            });
        } catch (LdapException $e) {
            $this->logger->error("❌ Échec de récupération LDAP pour le groupe [{$groupCn}]: {$e->getMessage()}");
            throw $e;
        }
    }
}
