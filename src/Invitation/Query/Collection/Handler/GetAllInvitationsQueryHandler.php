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

    public function handle(InvitationCollectionQueryInterface $query, InvitationCaseEnum $case): array
    {
        /** @var InvitationRepository $repository */
        $repository = $this->entityManager->getRepository(Invitation::class);

        return match (true) {
            $case === InvitationCaseEnum::CONFIRMED => $repository->getConfirmedInvitations(),
            $case === InvitationCaseEnum::PENDING => $repository->getPendingInvitations(),
            default => []
        };
    }
}
