<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Query\GetUnconfirmedInvitationsQuery;
use App\Repository\InvitationRepository;

class GetUnconfirmedInvitationsHandler implements GetUnconfirmedInvitationsHandlerInterface
{
    public function __construct(
        private InvitationRepository $invitationRepository,
    ) {
    }

    public function handle(GetUnconfirmedInvitationsQuery $query): array
    {
        return $this->invitationRepository->findPendingForReminder(
            $query->getReminderType(),
            $query->getIntervale()
        );
    }
}
