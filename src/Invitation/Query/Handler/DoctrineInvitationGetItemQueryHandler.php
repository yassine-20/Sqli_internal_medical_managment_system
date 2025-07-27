<?php

namespace App\Invitation\Query\Handler;

use App\Entity\Invitation;
use App\Invitation\Query\GetInvitationByIdQuery;
use App\Repository\InvitationRepository;

final class DoctrineInvitationGetItemQueryHandler implements InvitationGetItemQueryHandlerInterface
{
    public function __construct(private InvitationRepository $repo)
    {
    }

    public function handle(GetInvitationByIdQuery $query): ?Invitation
    {
        return $this->repo->findOneBy(['id' => $query->id]);
    }
}
