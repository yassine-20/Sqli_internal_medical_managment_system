<?php

namespace App\Service;

use App\Repository\AppointmentRepository;

class AppointmentCalendarService
{
    public function __construct(private AppointmentRepository $repository)
    {
    }

    /**
     * @return list<array{
     *  title: string,
     *  start: string,
     *  extendedProps: array{
     *      collaborator: string,
     *      visitType: string|null,
     *      visitTypeLabel: string|null
     *  }
     * }>
     */
    public function getCalendarEvents(): array
    {
        $appointments = $this->repository->findAll();
        $events = [];

        foreach ($appointments as $appointment) {
            $events[] = [
                'title' => $appointment->getDoctor(),
                'start' => $appointment->getVisitDate()->format('Y-m-d\TH:i:s'),
                'extendedProps' => [
                    'collaborator' => $appointment->getCollaboratorCn(),
                    'visitType' => $appointment->getVisitType()?->value,
                    'visitTypeLabel' => $appointment->getVisitType()?->label(),
                ],
            ];
        }

        return $events;
    }
}
