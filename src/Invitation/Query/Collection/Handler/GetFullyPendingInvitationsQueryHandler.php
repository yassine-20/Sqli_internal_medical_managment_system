<?php

namespace App\Invitation\Query\Collection\Handler;

use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation;
use App\Invitation\Query\Collection\InvitationCollectionQueryInterface;
use App\Repository\InvitationRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class GetFullyPendingInvitationsQueryHandler implements InvitationCollectionQueryHandlerInterface
{
    public function __construct(private EntityManagerInterface $em, private ObjectMapperInterface $mapper)
    {
    }

    public function handle(InvitationCollectionQueryInterface $query): array
    {
        /** @var InvitationRepository $repo */
        $repo = $this->em->getRepository(Invitation::class);

        $invitations = $repo->findFullyPending();

        $output = [];

        foreach ($invitations as $invitation) {
            $output[] = $this->mapper->map($invitation, InvitationDTO::class);
        }

        return $output;
    }
}
