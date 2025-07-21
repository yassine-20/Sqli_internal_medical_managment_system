<?php

namespace App\Domain\Invitation\Query\Handler;

use App\Domain\Invitation\Query\GetInvitationByIdQuery;
use App\Entity\Invitation as InvitationEntity;
use App\Repository\InvitationRepository;

final class DoctrineInvitationGetItemQueryHandler implements InvitationGetItemQueryHandlerInterface
{
    public function __construct(private InvitationRepository $repo)
    {
    }

    public function handle(GetInvitationByIdQuery $query): ?InvitationEntity
    {
        return $this->repo->find($query->id);
    }
}
