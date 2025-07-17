<?php

namespace App\Invitation\Query\Handler;

use App\Invitation\Query\GetUnconfirmedInvitationsQuery;

interface GetUnconfirmedInvitationsHandlerInterface
{
    public function handle(GetUnconfirmedInvitationsQuery $query): array;
}