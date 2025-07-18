<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;

class Invitation
{
    #[Assert\NotBlank]
    public string $doctorId;

    #[Assert\NotBlank]
    public string $collabId;

    #[Assert\NotBlank]
    public string $requestStatus;

    public ?string $requestReason = null;

    #[Assert\NotBlank]
    public string $createdBy;

    #[Assert\Valid]
    /** @var TimeSlot[] */
    public array $timeSlots = [];
}
