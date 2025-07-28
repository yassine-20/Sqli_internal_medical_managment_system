<?php

declare(strict_types=1);

namespace App\Api\State\Provider;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\ApiResource\EventResource;
use App\Entity\TimeSlot as TimeSlotEntity;
use App\Repository\TimeSlotRepository;
use Doctrine\ORM\EntityManagerInterface;

class EventProvider implements ProviderInterface
{
    public function __construct(private EntityManagerInterface $manager)
    {
    }

    public function provide(Operation $operation, array $uriVariables = [], array $context = []): object|array|null
    {
        /** @var TimeSlotRepository $repository */
        $repository = $this->manager->getRepository(TimeSlotEntity::class);

        /** @var TimeSlotEntity[] $elements */
        $elements = $repository->findAll();

        $events = [];

        foreach ($elements as $timeSlot) {
            $invitation = $timeSlot->getInvitation();

            $date = $timeSlot->getDay()->format('Y-m-d');
            $startTime = $timeSlot->getStartTime()->format('H:i:s');
            $endTime = $timeSlot->getEndTime()->format('H:i:s');


            $startDateTimeString = new \DateTime($date.'T'.$startTime);
            $endDateTimeString = new \DateTime($date.'T'.$endTime);

            $events[] = new EventResource(
                editable: false,
                start: $startDateTimeString,
                end: $endDateTimeString,
                title: $timeSlot->getType().' - '.$invitation->getCollaborator().' avec Dr. '.$invitation->getDoctor() ?? 'No title',
                backgroundColor: 'green',
                textColor: '#fff',
                id: $timeSlot->getId()
            );
        }

        return $events;
    }
}
