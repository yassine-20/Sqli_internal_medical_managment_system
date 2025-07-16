<?php

namespace App\DTO;


class Invitation
{
    public function __construct(
        public ?int $id = null,
        public string $collabEmail,
        public string $docEmail,
        public string $collaboratorId,
        public string $doctorId,
        public ?string $selectedSlot = null,
        public ?\DateTimeImmutable $collaboratorConfirmedAt = null,
        public ?\DateTimeImmutable $doctorConfirmedAt = null,
    ) {
    }
}
