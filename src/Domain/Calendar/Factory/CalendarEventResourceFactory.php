<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Factory;

use App\ApiResource\EventResource;
use App\Entity\Appointment;
use App\Service\Utils\Date\BuildDate;

class CalendarEventResourceFactory
{
    public function __construct(
        private BuildDate $dateBuilder,
    ) {
    }

    public function createEventResource(Appointment $input): ?EventResource
    {
        $timeSlot = $input->getTimeSlot();

        if (null === $timeSlot) {
            return null;
        }

        return new EventResource(
            editable: false,
            start: $this->dateBuilder->buildDatetimeFrom(
                $timeSlot->getDay(),
                $timeSlot->getStartTime(),
            ),
            textColor: '#FFF',
            end: $this->dateBuilder->buildDatetimeFrom(
                $timeSlot->getDay(),
                $timeSlot->getEndTime(),
            ),
            backgroundColor: $input->getVisitType()->color(),
            id: $input->getId(),
            title: \sprintf(
                '[Rendez-vous] avec %s, %s',
                $input->getCollaboratorCn(),
                $input->getDoctor(),
            ),
        );
    }
}
