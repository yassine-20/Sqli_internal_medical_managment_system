<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Query\GetInvitationByIdQuery;
use App\Entity\Invitation as InvitationEntity;

interface InvitationGetItemQueryHandlerInterface
{
    public function handle(GetInvitationByIdQuery $query): ?InvitationEntity;
}
