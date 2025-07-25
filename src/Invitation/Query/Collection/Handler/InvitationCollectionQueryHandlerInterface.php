<?php

namespace App\Invitation\Query\Collection\Handler;

use App\Invitation\Query\Collection\InvitationCollectionQueryInterface;

interface InvitationCollectionQueryHandlerInterface
{
    public function handle(InvitationCollectionQueryInterface $query, InvitationCaseEnum $case): array;
}
