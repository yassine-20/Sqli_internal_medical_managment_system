<?php

declare(strict_types=1);

namespace App\DTO;

class TimeSlot
{
    public ?string $identifier = null;

    public ?\DateTime $selectDay = null;

    public ?\DateTime $startTime = null;

    public ?\DateTime $endTime = null;
}
