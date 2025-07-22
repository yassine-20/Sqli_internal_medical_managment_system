<?php

namespace App\Mapper;

use App\DTO\TimeSlot as TimeSlotDto;
use App\Entity\TimeSlot;

class TimeSlotMapper
{
    public function toDTO(TimeSlot $entity): TimeSlotDto
    {
        $dto = new TimeSlotDto();
        $dto->identifier = (string) $entity->getId();
        $dto->selectDay = $entity->getDay();
        $dto->startTime = $entity->getStartTime();
        $dto->endTime = $entity->getEndTime();

        return $dto;
    }
}
