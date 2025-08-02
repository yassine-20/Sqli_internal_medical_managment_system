<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Factory;

use App\Domain\Calendar\Query\GetEventsQuery;
use Symfony\Component\HttpFoundation\Request;

class DefaultCalendarEventFactory extends AbstractCalendarEventFactory
{
    public function buildQuery(Request $request): GetEventsQuery
    {
        $parameters = $request->query->all();

        $parameters = $this->doBuildParameters($parameters);

        return new GetEventsQuery(
            type: $parameters['appointment_filter']['visitType'],
            collaborator: $parameters['appointment_filter']['collaborator'],
            doctor: $parameters['appointment_filter']['doctor'],
            to: (new \DateTime($parameters['end']))->setTime(0, 0, 0),
            from: (new \DateTime($parameters['start']))->setTime(23, 59, 59),
        );
    }

    private function doBuildParameters(array $inputParameters): array
    {
        return \array_replace([
            'appointment_filter' => [
                'visitType' => null,
                'doctor' => null,
                'collaborator' => null,
            ],
            'end' => new \DateTime(),
            'start' => new \DateTime(),
        ], $inputParameters);
    }
}
