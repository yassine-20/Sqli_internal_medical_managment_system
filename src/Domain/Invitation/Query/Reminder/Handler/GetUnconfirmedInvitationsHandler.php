<?php

namespace App\Domain\Invitation\Query\Reminder\Handler;

use App\Domain\Invitation\Query\Reminder\PendingInvitationQueryInterface;
use App\Entity\Invitation;
use App\Repository\InvitationRepository;
use Doctrine\ORM\EntityManagerInterface;

class GetUnconfirmedInvitationsHandler implements GetUnconfirmedInvitationsHandlerInterface
{
    public function __construct(
        private EntityManagerInterface $manager,
    ) {
    }

    /**
     * @return Invitation[]
     */
    public function handle(PendingInvitationQueryInterface $query): array
    {
        /** @var InvitationRepository $repository */
        $repository = $this->manager->getRepository(Invitation::class);

        return $repository->collaboratorsGetPendingInvitations($query->getLimitDate());
    }
}
