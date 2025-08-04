<?php

namespace App\DTO;

use App\Enum\VisitType;
use Symfony\Component\Validator\Constraints as Assert;

class BaseInvitation
{
public function __construct(
    #[Assert\NotNull()]
    public ?string $collaborator = null,
    #[Assert\NotNull()]
    public ?string $doctor = null,
    #[Assert\NotNull()]
    public ?VisitType $visitType = null,
)
{
}

}