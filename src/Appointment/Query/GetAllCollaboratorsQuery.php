<?php

namespace App\Appointment\Query;

use App\Appointment\Query\Interface\GetAllCollaboratorsQueryInterface;
use App\DTO\Collaborator;
use App\Security\Ldap\LdapEntryProviderInterface;

readonly class GetAllCollaboratorsQuery implements GetAllCollaboratorsQueryInterface
{
    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider,
    ) {
    }

    public function get(): array
    {
        $entries = $this->ldapEntryProvider->getUsersByGroup('USER');

        return array_map(fn ($e) => new Collaborator(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0]
        ), $entries);
    }
}
