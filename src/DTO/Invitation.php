<?php

// src/DTO/Invitation.php

namespace App\DTO;

use App\Entity\Invitation as InvitationEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

#[Map(target: InvitationEntity::class)]
class Invitation
{
    #[Assert\NotNull(message: 'L\'heure de début est obligatoire.')]
    public ?\DateTimeInterface $startTime = null;

    public ?\DateTimeInterface $endTime = null;
}
