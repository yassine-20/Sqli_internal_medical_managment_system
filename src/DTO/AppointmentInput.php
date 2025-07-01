<?php

namespace App\DTO;

use App\Entity\Appointment;
use App\Mapper\ToVisiteTypeEnumTransformer;
use App\Transformer\UserTransformer;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(target: Appointment::class)]
class AppointmentInput
{
    #[Map(target: 'collaboratorCn', transform: [UserTransformer::class, 'toCn'])]
    public ?User $collaborator = null;

    #[Map(target: 'doctor', transform: [UserTransformer::class, 'toCn'])]
    public ?User $doctor = null;

    #[Map(target: 'visitType', transform: ToVisiteTypeEnumTransformer::class)]
    public ?string $visitType = null;

    #[Map(target: 'visitDate')]
    public ?\DateTimeInterface $visitDate = null;

    #[Map(target: 'confirmed')]
    public bool $confirmed = false;

    #[Map(target: 'slots', type: 'array<App\DTO\AppointmentSlotInput>')]
    public array $slots = [];


    public ?string $identifier = null;
    public ?string $action = null;

    public function getId(): ?int
    {
        if ($this->identifier === null) {
            return null;
        }
        return (int) $this->identifier;
    }
}

