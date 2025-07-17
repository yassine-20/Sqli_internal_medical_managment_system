<?php

namespace App\Mapper;

use App\DTO\SpontaneousVisit as SpontaneousVisitDto;
use App\Entity\SpontaneousVisit;

readonly class SpontaneousVisitMapper
{
    public function mapDtoToEntity(SpontaneousVisitDto $dto): SpontaneousVisit
    {
        $entity = new SpontaneousVisit();
        $entity->setMotif($dto->motif);
        $entity->setCollaboratorName($dto->collaboratorIdentifier);
        $entity->setCreatedAt(new \DateTimeImmutable());

        return $entity;
    }
}
