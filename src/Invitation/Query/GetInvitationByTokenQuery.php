<?php

namespace App\Invitation\Query;
final class GetInvitationByTokenQuery
{
    public function __construct(public readonly string $token) {}
}