<?php

namespace App\DTO;

use App\Entity\Appointment as AppointmentEntity;
use App\Mapper\ToVisiteTypeEnumTransformer;
use App\Transformer\UserTransformer;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(target: AppointmentEntity::class)]
class Appointment
{
    #[Map(target: 'collaboratorCn', transform: [UserTransformer::class, 'toCn'])]
    public ?User $collaborator = null;

    #[Map(target: 'doctor', transform: [UserTransformer::class, 'toCn'])]
    public ?User $doctor = null;

    #[Map(target: 'visitType', transform: ToVisiteTypeEnumTransformer::class)]
    public ?string $visitType = null;

    #[Map(target: 'visitDate')]
    public ?\DateTimeInterface $visitDate = null;

    public string $identifier;
}
