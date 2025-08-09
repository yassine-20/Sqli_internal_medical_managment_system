<?php

namespace App\DTO\Visit;

use App\DTO\User;

class SpontaneousVisit
{
    public ?User $collaborator = null;
    public ?string $reason = null;
    public ?\DateTimeImmutable $createdAt = null;
}