<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class ConfirmTimeSlot
{
    #[Assert\NotNull]
    public int $invitationId;

    #[Assert\NotNull]
    public int $timeSlotId;
}
