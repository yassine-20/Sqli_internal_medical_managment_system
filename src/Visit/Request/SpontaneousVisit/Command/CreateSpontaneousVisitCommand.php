<?php

declare(strict_types=1);

namespace App\Visit\Request\SpontaneousVisit\Command;

use App\DTO\SpontaneousVisit;
use App\File\Uploader;
use App\Mapper\SpontaneousVisitMapper;
use Doctrine\ORM\EntityManagerInterface;

final readonly class CreateSpontaneousVisitCommand implements VisitRequestCommandInterface
{
    public function __construct(
        private EntityManagerInterface $em,
        private SpontaneousVisitMapper $mapper,
        private Uploader $uploader,
    ) {
    }

    public function execute(SpontaneousVisit $visit): void
    {
        $entity = $this->mapper->mapDtoToEntity($visit);
        $fileNames = [];
        foreach ($visit->attachments ?? [] as $file) {
            $fileNames[] = $this->uploader->upload($file);
        }
        $entity->setAttachments($fileNames);

        $this->em->persist($entity);
        $this->em->flush();
    }
}
