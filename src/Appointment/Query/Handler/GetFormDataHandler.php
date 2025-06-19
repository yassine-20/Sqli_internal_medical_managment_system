<?php

namespace App\Appointment\Query\Handler;

use App\Appointment\Query\GetFormDataQuery;
use App\DTO\Collaborator;
use App\DTO\Doctor;
use App\Security\Ldap\LdapEntryProviderInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler(bus: 'query.bus')]
readonly class GetFormDataHandler
{
    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider,
    ) {
    }


    /**
     * @return array{
     *     collaborators: Collaborator[],
     *     doctors: Doctor[]
     * }
     */
    public function __invoke(GetFormDataQuery $query): array
    {
        $collabEntries = $this->ldapEntryProvider->getUsersByGroup('USER');
        $doctorEntries = $this->ldapEntryProvider->getUsersByGroup('DOCTOR');

        $collaborators = array_map(fn ($e) => new Collaborator(
            $e->getAttribute('displayName')[0] ?? $e->getAttribute('cn')[0],
            $e->getAttribute('mail')[0] ?? '',
            $e->getAttribute('cn')[0] ?? null
        ), $collabEntries);

        $doctors = array_map(fn ($e) => new Doctor(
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
