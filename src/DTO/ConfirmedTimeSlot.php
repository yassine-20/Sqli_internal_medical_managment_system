<?php

declare(strict_types=1);

namespace App\DTO;

use App\Entity\TimeSlot as TimeSlotEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[Map(source: TimeSlotEntity::class, if: [self::class, 'isOnline'])]
class ConfirmedTimeSlot
{
    #[Map(source: 'day')]
    public \DateTime $day;

    #[Map(source: 'startTime')]
    public \DateTime $fromTime;

    #[Map(source: 'endTime')]
    public \DateTime $toTime;

    #[Map(if: false)]
    public Invitation $invitation;
}
