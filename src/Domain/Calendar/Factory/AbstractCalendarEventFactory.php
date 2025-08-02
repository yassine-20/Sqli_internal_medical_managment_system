<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Factory;

use App\ApiResource\EventResource;
use App\Domain\Calendar\Handler\GetEventsQueryHandlerInterface;
use App\Domain\Calendar\Query\GetEventsQuery;
use App\Entity\Appointment as AppointmentEntity;
use Symfony\Component\HttpFoundation\Request;

abstract class AbstractCalendarEventFactory
{
    public function __construct(private GetEventsQueryHandlerInterface $handler,
        private CalendarEventResourceFactory $factory,
    ) {
    }

    abstract public function buildQuery(Request $request): GetEventsQuery;

    public function getResults(Request $request): array
    {
        $query = $this->buildQuery($request);

        $appointmentsSet = $this->handler->handle($query);

        $events = [];

        /** @var AppointmentEntity $item */
        foreach ($appointmentsSet as $item) {
            if (false === ($resource = $this->doCreateEventResourceObject($item))) {
                continue;
            }

            $events[] = $resource;
        }

        return $events;
    }

    private function doCreateEventResourceObject(AppointmentEntity $input): EventResource|false
    {
        $output = $this->factory->createEventResource($input);

        if (null === $output) {
            return false;
        }

        return $output;
    }
}
