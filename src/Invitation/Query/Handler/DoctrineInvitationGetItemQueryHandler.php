<?php

namespace App\Invitation\Query\Handler;

use App\Invitation\Query\GetInvitationByTokenQuery;
use App\Repository\InvitationRepository;
use App\Entity\Invitation;

final class DoctrineInvitationGetItemQueryHandler implements InvitationGetItemQueryHandlerInterface
{
    public function __construct(private InvitationRepository $repo) {}

    public function handle(GetInvitationByTokenQuery $query): ?Invitation
    {
        return $this->repo->findOneBy(['token' => $query->token]);
    }
}