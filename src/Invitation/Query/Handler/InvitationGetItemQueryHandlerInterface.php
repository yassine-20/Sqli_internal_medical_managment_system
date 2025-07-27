<?php

namespace App\Invitation\Query\Handler;

use App\Entity\Invitation;
use App\Invitation\Query\GetInvitationByIdQuery;

interface InvitationGetItemQueryHandlerInterface
{
    public function handle(GetInvitationByIdQuery $query): ?Invitation;
}
