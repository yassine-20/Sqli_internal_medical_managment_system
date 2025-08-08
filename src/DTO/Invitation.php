<?php

namespace App\DTO;

use App\Entity\Invitation as InvitationEntity;
use App\Mapper\AppointmentToDtoMapper;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: InvitationEntity::class)]
class Invitation
{
    #[Map(if: false)]
    public ?string $confirmationUrl = null;

    public function __construct(
        #[Map(if: false)]
        #[Map(source: 'id')]
        public ?int $identifier = null,
        #[Map(source: 'collaborator', transform: AppointmentToDtoMapper::class)]
        public User $collaborator,
        #[Map(source: 'doctor', transform: AppointmentToDtoMapper::class)]
        public User $doctor,
        #[Map(if: false)]
        public ?\DateTimeImmutable $collaboratorConfirmedAt = null,
        #[Map(if: false)]
        public ?\DateTimeImmutable $doctorConfirmedAt = null,
        public ?\DateTimeImmutable $lastReminderSentAt = null,
        public ?bool $confirmedByDoctor = null,
        public ?bool $confirmedByCollaborator = null,
    ) {
    }

    public function isConfirmed(): bool
    {
        return true === $this->confirmedByCollaborator && true === $this->confirmedByDoctor;
    }

    public function isPending(): bool
    {
        return null === $this->confirmedByCollaborator && null === $this->confirmedByDoctor;
    }
}
