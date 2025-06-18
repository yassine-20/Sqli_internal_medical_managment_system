<?php

namespace App\Appointment\Query\Handler;

use App\DTO\User;
use App\Appointment\Query\GetFormDataQuery;
use App\Security\Ldap\LdapEntryProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;


#[AsMessageHandler(bus: 'query.bus')]
class GetFormDataHandler
{
    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider
    ) {}

    public function __invoke(GetFormDataQuery $query): array
    {
        $collabEntries = $this->ldapEntryProvider->getUsersByGroup('USER');
        $doctorEntries = $this->ldapEntryProvider->getUsersByGroup('DOCTOR');

        $collaborators = array_map(fn($e) => new User(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0] ?? null
        ), $collabEntries);

        $doctors = array_map(fn($e) => new User(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0]
        ), $doctorEntries);

        return [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ];
    }
}