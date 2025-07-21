<?php

namespace App\Domain\Invitation\Query;

final class GetInvitationByIdQuery
{
    public function __construct(public readonly int $id)
    {
    }
}
