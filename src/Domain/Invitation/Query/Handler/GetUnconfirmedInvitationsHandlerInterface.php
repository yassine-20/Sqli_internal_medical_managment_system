<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Query\GetUnconfirmedInvitationsQuery;

interface GetUnconfirmedInvitationsHandlerInterface
{
    public function handle(GetUnconfirmedInvitationsQuery $query): array;
}