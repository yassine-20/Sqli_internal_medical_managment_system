<?php

declare(strict_types=1);

namespace App\Security\UserProvider;

use App\Security\Ldap\LdapEntryProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Ldap\Ldap;
use Symfony\Component\Ldap\Security\LdapUser;
use Symfony\Component\Security\Core\Exception\UnsupportedUserException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Core\User\UserProviderInterface;

/**
 * @implements UserProviderInterface<LdapUser>
 */
final readonly class LdapUserProvider implements UserProviderInterface
{
    /**
     * @param array<int, array{group_name: string, equivalent_roles: string}> $roleMapping
     */
    public function __construct(
        private Ldap $ldap,
        #[Autowire(env: 'LDAP_BASE_DN')]
        private string $baseDn,
        private LdapEntryProviderInterface $ldapEntryFetcher,
        #[Autowire('%app.security.role_mapping%')]
        private array $roleMapping,
        #[Autowire(env: 'SEARCH_DN')]
        private string $searchDn,
        #[Autowire(env: 'LDAP_ADMIN_PASSWORD')]
        private string $searchPassword,
    ) {
    }

    public function refreshUser(UserInterface $user): UserInterface
    {
        if (!$user instanceof LdapUser) {
            throw new UnsupportedUserException(\sprintf('instances of "%s" are not supported.', \get_class($user)));
        }

        return $this->loadUserByIdentifier($user->getUserIdentifier());
    }

    public function supportsClass(string $class): bool
    {
        return LdapUser::class === $class || is_subclass_of($class, LdapUser::class);
    }

    public function loadUserByIdentifier(string $identifier): UserInterface
    {
        $entry = $this->ldapEntryFetcher->getUserEntry($identifier);

        $username = $entry->getAttribute('cn')[0];
        $password = $entry->getAttribute('userPassword')[0];
        $displayName = $entry->getAttribute('displayName')[0] ?? $username;
        $roles = $this->fetchRoles($username);

        return new LdapUser(
            entry: $entry,
            identifier: $username,
            password: $password,
            roles: $roles,
            extraFields: ['displayName' => $displayName]
        );
    }

    /**
     * @return string[]
     */
    private function fetchRoles(string $identifier): array
    {
        $this->ldap->bind($this->searchDn, $this->searchPassword);

        $query = \sprintf('(member=cn=%s,ou=users,%s)', $identifier, $this->baseDn);
        $search = $this->ldap->query(\sprintf('ou=groups,%s', $this->baseDn), $query);
        $entries = $search->execute()->toArray();

        $roles = [];

        foreach ($entries as $entry) {
            $groupName = $entry->getAttribute('cn')[0];

            foreach ($this->roleMapping as $mapping) {
                if ($mapping['group_name'] === $groupName) {
                    $roles[] = $mapping['equivalent_roles'];
                }
            }
        }

        $roles[] = 'ROLE_USER';

        return array_unique($roles);
    }
}
