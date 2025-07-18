<?php

namespace App\DTO;

use App\Entity\Appointment as AppointmentEntity;
use App\Mapper\ToVisiteTypeEnumTransformer;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: AppointmentEntity::class)]
class Appointment
{
    #[Map(target: 'timeSlot')]
    #[Assert\NotNull(message: 'Le créneau horaire est obligatoire.')]
    public ?TimeSlot $timeSlot = null;

    #[Map(target: 'visitType', transform: ToVisiteTypeEnumTransformer::class)]
    public ?string $visitType = null;

    public ?bool $isCancelled = false;
    public ?string $cancellationReason = null;
    public ?string $cancelledBy = null;
    public ?\DateTimeImmutable $cancelledAt = null;
}
