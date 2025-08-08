<?php

declare(strict_types=1);

namespace App\DTO;

use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: \App\Entity\TimeSlot::class)]
class TimeSlot
{
    #[Map(source: 'id')]
    public ?string $identifier = null;

    #[Map(if: false)]
    public ?\DateTime $selectDay = null;

    #[Map(if: false)]
    public ?\DateTime $startTime = null;

    #[Map(if: false)]
    public ?\DateTime $endTime = null;
}
