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

    #[Map(if: false)]
    public ?SelectedTimeSlot $selectedTimeSlot = null;

    public function __construct(
        #[Map(if: false)]
        public ?int $identifier = null,
        #[Map(source: 'collaborator', transform: AppointmentToDtoMapper::class)]
        public User $collaborator,
        #[Map(source: 'doctor', transform: AppointmentToDtoMapper::class)]
        public User $doctor,
        #[Map(if: false)]
        public ?\DateTimeImmutable $collaboratorConfirmedAt = null,
        #[Map(if: false)]
        public ?\DateTimeImmutable $doctorConfirmedAt = null,
        private ?\DateTimeImmutable $lastReminderSentAt = null,
    ) {
    }
}
