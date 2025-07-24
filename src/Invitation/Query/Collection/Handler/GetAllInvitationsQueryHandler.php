<?php

namespace App\Invitation\Query\Collection\Handler;

use App\Entity\Invitation;
use App\Invitation\Query\Collection\InvitationCollectionQueryInterface;
use App\Repository\InvitationRepository;
use Doctrine\ORM\EntityManagerInterface;

class GetAllInvitationsQueryHandler implements InvitationCollectionQueryHandlerInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    public function handle(InvitationCollectionQueryInterface $query): array
    {
        /** @var InvitationRepository $repository */
        $repository = $this->entityManager->getRepository(Invitation::class);

        return $repository->findAllOrderedByCreationDate();
    }
}
