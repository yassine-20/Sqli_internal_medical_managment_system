<?php

namespace App\Entity;

use App\Mapper\AppointmentToDtoMapper;
use App\Repository\SpontaneousVisitRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[ORM\Entity(repositoryClass: SpontaneousVisitRepository::class)]
class SpontaneousVisit
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Map(target: 'reason')]
    private ?string $motif = null;

    #[ORM\Column(type: Types::JSON, nullable: false)]
    private array $attachments = [];

    #[ORM\Column]
    #[Map(target: 'createdAt')]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 255)]
    #[Map(target: 'collaborator', transform: AppointmentToDtoMapper::class)]
    private ?string $collaboratorName = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMotif(): ?string
    {
        return $this->motif;
    }

    public function setMotif(string $motif): static
    {
        $this->motif = $motif;

        return $this;
    }

    public function getAttachments(): array
    {
        return $this->attachments;
    }

    public function setAttachments(array $attachments): static
    {
        $this->attachments = $attachments;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCollaboratorName(): ?string
    {
        return $this->collaboratorName;
    }

    public function setCollaboratorName(string $collaboratorName): static
    {
        $this->collaboratorName = $collaboratorName;

        return $this;
    }
}
