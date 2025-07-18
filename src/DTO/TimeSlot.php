<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class TimeSlot
{
    #[Assert\NotNull]
    public ?\DateTimeInterface $date = null;

    #[Assert\NotNull]
    public ?\DateTimeInterface $startTime = null;

    #[Assert\NotNull]
    public ?\DateTimeInterface $endTime = null;

    public ?bool $isConfirmedByCollab = false;

    public ?bool $isConfirmedByMed = false;
}
