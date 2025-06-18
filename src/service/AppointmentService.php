<?php

namespace App\service;

use App\DTO\User;
use App\Entity\Appointment;
use App\Interface\AppointmentServiceInterface;
use App\Security\Ldap\LdapEntryProviderInterface;
use Doctrine\ORM\EntityManagerInterface;



readonly class AppointmentService implements AppointmentServiceInterface
{

    public function __construct(
        private LdapEntryProviderInterface $ldapEntryProvider,
         private EntityManagerInterface    $em,
    ) {}

    public function prepareFormData(): array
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
            $e->getAttribute('mail')[0]        ?? '',
            $e->getAttribute('cn')[0]
        ), $doctorEntries);

        return [
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ];
    }

    public function saveAppointment(Appointment $appointment): void
    {
        $this->em->persist($appointment);
        $this->em->flush();
    }

}