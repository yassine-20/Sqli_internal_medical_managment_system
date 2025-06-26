<?php

declare(strict_types=1);

namespace App\Profile\Query\Handler;

use App\DTO\User;
use App\Profile\Query\ProfileQueryInterface;
use App\Security\Ldap\LdapEntryProviderInterface;

class GetUserFromLdapQueryHandler implements ProfileQueryHandlerInterface
{
    public function __construct(
        private LdapEntryProviderInterface $provider,
    ){

    }

    public function handle(ProfileQueryInterface $query): User
    {
        $entry = $this->provider->getUserEntry($query->getUserIdentifier());

        return new User(
            displayName: $entry->getAttribute('displayName')[0] ?? 'N/A',
            cn: $entry->getAttribute('cn')[0] ?? 'N/A',
            mail: $entry->getAttribute('mail')[0] ?? 'N/A',
        );
    }
}
