<?php
namespace App\Invitation\Query\Handler;

use App\Entity\Invitation;
use App\Invitation\Query\GetInvitationByTokenQuery;

interface InvitationGetItemQueryHandlerInterface
{
    public function handle(GetInvitationByTokenQuery $query): ?Invitation;
}