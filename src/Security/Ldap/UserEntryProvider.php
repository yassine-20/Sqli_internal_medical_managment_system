<?php

declare(strict_types=1);

namespace App\Security\Ldap;

use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Security\Core\Exception\UserNotFoundException;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final readonly class UserEntryProvider implements LdapEntryProviderInterface
{
    public function __construct(
        private Ldap $ldap,
        private CacheInterface $cache,
        private LoggerInterface $logger,
        #[Autowire(env: 'SEARCH_DN')] private string $searchDn,
        #[Autowire(env: 'LDAP_ADMIN_PASSWORD')] private string $searchPassword,
        #[Autowire(env: 'LDAP_BASE_DN')] private string $baseDn,
    ) {
    }

    public function getUserEntry(string $identifier): Entry
    {
        return $this->cache->get('ldap_user_'.$identifier, function (ItemInterface $item) use ($identifier) {
            $item->expiresAfter(3600);
            $this->logger->info("🔍 Appel LDAP réel → récupération de l'utilisateur [{$identifier}]");

            $this->ldap->bind(dn: $this->searchDn, password: $this->searchPassword);
            $search = $this->ldap->query($this->baseDn, \sprintf('(cn=%s)', $identifier));
            $entries = $search->execute()->toArray();

            if (1 !== \count($entries)) {
                $this->logger->warning("❌ Utilisateur LDAP introuvable : [{$identifier}]");
                throw new UserNotFoundException('User not found.');
            }

            return \reset($entries);
        });
    }

    /**
     * @return Entry[]
     */
    public function getUsersByGroup(string $groupCn): array
    {
        $this->logger->info("🔍 Appel LDAP réel → récupération des membres du groupe [{$groupCn}]");

        $this->ldap->bind(dn: $this->searchDn, password: $this->searchPassword);

        $groupQuery = $this->ldap->query(
            sprintf('ou=groups,%s', $this->baseDn),
            sprintf('(cn=%s)', $groupCn)
        );
        $groups = $groupQuery->execute()->toArray();
        if (empty($groups)) {
            $this->logger->warning("❌ Groupe LDAP introuvable : [{$groupCn}]");

            return [];
        }

        $membersDn = $groups[0]->getAttribute('member');
        $entries = [];
        foreach ($membersDn as $dn) {
            preg_match('/cn=([^,]+)/i', $dn, $matches);
            $cn = $matches[1] ?? null;
            if ($cn) {
                $userQuery = $this->ldap->query(
                    sprintf('ou=users,%s', $this->baseDn),
                    sprintf('(cn=%s)', $cn)
                );
                $result = $userQuery->execute()->toArray();
                if (!empty($result)) {
                    $entries[] = $result[0];
                }
            }
        }

        return $entries;
    }
}
