<?php

namespace App\Appointment\Query;

use App\Appointment\Query\Interface\GetAllDoctorsQueryInterface;
use App\DTO\Doctor;
use App\Security\Ldap\LdapEntryProviderInterface;

readonly class GetAllDoctorsQuery implements GetAllDoctorsQueryInterface
{
    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider,
    ) {
    }

    public function get(): array
    {
        $entries = $this->ldapEntryProvider->getUsersByGroup('DOCTOR');

        return array_map(fn ($e) => new Doctor(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0]
        ), $entries);
    }
}
