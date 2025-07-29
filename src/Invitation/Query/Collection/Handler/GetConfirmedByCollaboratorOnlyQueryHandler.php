<?php

namespace App\Invitation\Query\Collection\Handler;

use App\Entity\Invitation;
use App\Invitation\Query\Collection\InvitationCollectionQueryInterface;
use App\Repository\InvitationRepository;
use Doctrine\ORM\EntityManagerInterface;

class GetConfirmedByCollaboratorOnlyQueryHandler implements InvitationCollectionQueryHandlerInterface
{
    public function __construct(private EntityManagerInterface $em)
    {
    }

    public function handle(InvitationCollectionQueryInterface $query): array
    {
        /** @var InvitationRepository $repo */
        $repo = $this->em->getRepository(Invitation::class);

        return $repo->findConfirmedByCollaboratorOnly();
    }
}
