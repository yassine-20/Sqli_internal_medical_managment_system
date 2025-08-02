<?php

declare(strict_types=1);

namespace App\Domain\Calendar\Query;

class GetEventsQuery
{
    public function __construct(
        private \DateTimeInterface $from,
        private \DateTimeInterface $to,
        private ?string $doctor = null,
        private ?string $collaborator = null,
        private ?string $type = null,
    ) {
    }

    public function getFrom(): \DateTimeInterface
    {
        return $this->from;
    }

    public function getTo(): \DateTimeInterface
    {
        return $this->to;
    }

    public function getDoctor(): ?string
    {
        return $this->doctor;
    }

    public function getCollaborator(): ?string
    {
        return $this->collaborator;
    }

    public function getType(): ?string
    {
        return $this->type;
    }
}
