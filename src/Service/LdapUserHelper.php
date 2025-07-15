<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Symfony\Component\Ldap\LdapInterface;
use Symfony\Contracts\Cache\CacheInterface;

class LdapUserHelper
{
    public function __construct(
        private LdapInterface $ldap,
        private CacheInterface $cache,
        private string $baseDn,
        private ?LoggerInterface $logger = null,
    ) {
    }

    public function getDisplayName(string $cn): string
    {
        try {
            $query = $this->ldap->query($this->baseDn, sprintf('(cn=%s)', $cn));
            $results = $query->execute();

            foreach ($results as $entry) {
                $attrs = $entry->getAttributes();

                return $attrs['displayName'][0]
                    ?? $attrs['displayname'][0]
                    ?? ($attrs['givenName'][0] ?? '').' '.($attrs['sn'][0] ?? '')
                    ?? $cn;
            }
        } catch (\Throwable $e) {
            $this->logger?->error("LDAP error for $cn: ".$e->getMessage());
        }

        return $cn;
    }
}
