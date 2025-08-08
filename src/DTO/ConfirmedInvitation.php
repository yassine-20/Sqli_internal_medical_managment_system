<?php

namespace App\DTO;

use Symfony\Component\ObjectMapper\Attribute\Map;

class ConfirmedInvitation
{
    public ?User $collaborator = null;

    public ?User $doctor = null;

    public ?ConfirmedTimeSlot $confirmedTimeSlot = null;

    #[Map(source: 'id')]
    public ?string $identifier = null;
}
