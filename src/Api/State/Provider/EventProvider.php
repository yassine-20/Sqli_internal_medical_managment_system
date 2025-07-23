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

        return [
            new EventResource(
                editable: false,
                start: new \DateTime('2025-07-23T10:00:00'),
                title: 'Visite Annuelle',
                end: new \DateTime('2025-07-23T11:00:00'),
                backgroundColor: '#3788d8',
                textColor: '#fff',
                id: 1,
            ),
        ];
        /*return $elements;*/
    }
}
