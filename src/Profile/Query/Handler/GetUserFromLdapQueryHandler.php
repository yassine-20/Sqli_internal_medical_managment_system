<?php

/**
 * This service will retrieve a given user from LDAP.
 * Transforms the LdapUser into the User DTO.
 */

namespace App\Profile\Query\Handler;

use App\DTO\User as UserDTO;
use App\Profile\Query\ProfileQueryInterface;
use App\Security\Ldap\LdapEntryProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
class GetUserFromLdapQueryHandler implements ProfileQueryHandlerInterface
{
    public function __construct(
        private LdapEntryProviderInterface $provider,
    ) {
    }

    public function handle(ProfileQueryInterface $query): UserDTO
    {
        $entry = $this->provider->getUserEntry($query->getUserIdentifier());

        return new UserDTO(
            displayName: $entry->getAttribute('displayName')[0] ?? 'N/A',
            mail: $entry->getAttribute('mail')[0] ?? 'N/A',
            cn: $entry->getAttribute('cn')[0] ?? 'N/A',
        );
    }
}
