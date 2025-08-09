<?php

declare(strict_types=1);

namespace App\Mapper\Transform;

use App\Entity\Appointment as AppointmentEntity;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class TimeSlotToDayTransformer implements TransformCallableInterface
{
    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$source instanceof AppointmentEntity) {
            return null;
        }

        $timeSlot = $source->getTimeSlot();

        return $timeSlot?->getDay();
    }
}
