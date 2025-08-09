<?php

declare(strict_types=1);

namespace App\Visit\Request\SpontaneousVisit\Query\Collection;

use App\Entity\SpontaneousVisit as SpontaneousVisitEntity;
use App\DTO\Visit\SpontaneousVisit as SpontaneousVisitDTO;
use App\Repository\SpontaneousVisitRepository;
use App\Visit\Request\SpontaneousVisit\Query\PendingVisitsQueryInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class DefaultPendingVisitsQueryHandler implements PendingVisitsQueryHandlerInterface
{
    public function __construct(
        private ObjectMapperInterface $objectMapper,
        private EntityManagerInterface $entityManager
    )
    {
    }

    public function handle(PendingVisitsQueryInterface $query): array
    {
        /** @var SpontaneousVisitRepository $repository */
        $repository = $this->entityManager->getRepository(SpontaneousVisitEntity::class);

        $items = $repository->getSpontaneousVisits();

        $output = [];

        foreach ($items as $item) {
            $object = $this->objectMapper->map($item, SpontaneousVisitDTO::class);

            $output[] = $object;
        }

        return $output;
    }
}
