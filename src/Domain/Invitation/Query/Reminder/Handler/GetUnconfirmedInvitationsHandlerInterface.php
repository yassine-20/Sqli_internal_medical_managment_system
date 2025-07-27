<?php

namespace App\Domain\Invitation\Query\Reminder\Handler;

use App\Domain\Invitation\Query\Reminder\PendingInvitationQueryInterface;

interface GetUnconfirmedInvitationsHandlerInterface
{
    public function handle(PendingInvitationQueryInterface $query): array;
}
