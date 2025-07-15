<?php

namespace App\Visit\Request\SpontaneousVisit\Command;

use App\DTO\SpontaneousVisit;
use App\File\Uploader;
use App\Mapper\SpontaneousVisitMapper;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class CreateSpontaneousVisitCommand implements SpontaneousVisitCommandInterface
{
    private const MAX_FILE_SIZE = 2097152;

    private const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
    ];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly SpontaneousVisitMapper $mapper,
        private Uploader $uploader,
    ) {
    }

    public function execute(SpontaneousVisit $visitDto): void
    {
        $entity = $this->mapper->mapDtoToEntity($visitDto);

        $fileNames = [];
        foreach ($visitDto->attachments ?? [] as $file) {
            if (!$file instanceof UploadedFile) {
                continue;
            }

            if ($file->getSize() > self::MAX_FILE_SIZE) {
                throw new \RuntimeException(sprintf('Le fichier "%s" dépasse la taille maximale de 2 Mo.', $file->getClientOriginalName()));
            }

            if (!in_array($file->getMimeType(), self::ALLOWED_MIME_TYPES, true)) {
                throw new \RuntimeException(sprintf('Le type de fichier "%s" n\'est pas autorisé. Fichier : %s', $file->getMimeType(), $file->getClientOriginalName()));
            }

            $fileNames[] = $this->uploader->upload($file);
        }

        $entity->setAttachments($fileNames);

        $this->em->persist($entity);
        $this->em->flush();
    }
}
