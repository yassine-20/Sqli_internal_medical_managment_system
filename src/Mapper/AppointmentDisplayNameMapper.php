<?php

namespace App\Mapper;

use App\DTO\Appointment as AppointmentDto;
use App\Entity\Appointment;
use App\Service\LdapUserHelper;
use Symfony\Component\ObjectMapper\Attribute\AsMapper;
use Symfony\Component\ObjectMapper\MapperInterface;

#[AsMapper]
class AppointmentDisplayNameMapper implements MapperInterface
{
    public function __construct(private LdapUserHelper $ldapUserHelper)
    {
    }

    public function supports(object $source, string $targetClass): bool
    {
        return $source instanceof Appointment && AppointmentDto::class === $targetClass;
    }

    public function map(object $source, object $target, array $context = []): void
    {
        if (!$target instanceof AppointmentDto || !$source instanceof Appointment) {
            return;
        }

        $target->doctorDisplayName = $this->ldapUserHelper->getDisplayName($source->getDoctor());
        $target->collaboratorDisplayName = $this->ldapUserHelper->getDisplayName($source->getCollaboratorCn());
    }
}