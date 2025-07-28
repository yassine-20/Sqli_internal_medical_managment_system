<?php

declare(strict_types=1);

namespace App\ApiResource;

use App\Entity\TimeSlot as TimeSlotEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(target: TimeSlotEntity::class)]
class TimeSlotResource
{
    #[Map(target: 'day')]
    public ?\DateTime $day = null;

    #[Map(target: 'startTime')]
    public ?\DateTime $startTime = null;

    #[Map(target: 'endTime')]
    public ?\DateTime $endTime = null;

    #[Map(target: 'type')]
    public ?string $type = null;

    #[Map(target: 'declineReason')]
    public ?string $declineReason = null;
}
