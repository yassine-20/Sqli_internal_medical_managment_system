<?php

namespace App\DTO;

use App\Entity\Appointment as AppointmentEntity;
use App\Mapper\ToVisiteTypeEnumTransformer;
use App\Transformer\UserTransformer;
use App\Validator\Constraints\FutureDate;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: AppointmentEntity::class)]
class Appointment
{
    #[Map(target: 'collaboratorCn', transform: [UserTransformer::class, 'toCn'])]
    public ?User $collaborator = null;

    #[Map(target: 'doctor', transform: [UserTransformer::class, 'toCn'])]
    public ?User $doctor = null;

    #[Map(target: 'visitType', transform: ToVisiteTypeEnumTransformer::class)]
    public ?string $visitType = null;

    #[Assert\NotNull(message: 'La date de visite est obligatoire.')]
    #[FutureDate]
    public ?\DateTimeInterface $visitDate = null;

    public string $identifier;

    public ?bool $confirmed = false;

    public ?string $doctorDisplayName = null;

    public ?string $collaboratorDisplayName = null;

    #[Map(target: 'status')]
    public ?string $status = 'pending';

    #[Map(target: 'isPresent')]
    public ?bool $isPresent = null;

    #[Assert\Type('string')]
    public ?string $modificationReason = null;

    public ?int $timeSlotId = null;

    public ?\DateTimeInterface $startTime = null;

    public ?\DateTimeInterface $endTime = null;
}
