<?php

namespace App\Entity;

use App\Repository\InvitationRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InvitationRepository::class)]
class Invitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255, unique: true)]
    private ?string $token;

    #[ORM\Column(length: 255)]
    private string $CollabEmail;

    #[ORM\Column(length: 255)]
    private string $DocEmail;

    #[ORM\Column]
    private string $collaboratorId;

    #[ORM\Column]
    private string $doctorId;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $selectedSlot = null;
    #[ORM\Column]
    private \DateTimeImmutable $createdAt; // when RH created this invitation

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $collaboratorConfirmedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $doctorConfirmedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }


    public function getCollabEmail(): string
    {
        return $this->CollabEmail;
    }

    public function setCollabEmail(string $CollabEmail): self
    {
        $this->CollabEmail = $CollabEmail;

        return $this;
    }

    public function getDocEmail(): string
    {
        return $this->DocEmail;
    }

    public function setDocEmail(string $DocEmail): self
    {
        $this->DocEmail = $DocEmail;

        return $this;
    }

    public function getCollaboratorId(): string
    {
        return $this->collaboratorId;
    }

    public function setCollaboratorId(string $collaboratorId): self
    {
        $this->collaboratorId = $collaboratorId;

        return $this;
    }

    public function getDoctorId(): string
    {
        return $this->doctorId;
    }

    public function setDoctorId(string $doctorId): self
    {
        $this->doctorId = $doctorId;

        return $this;
    }

    public function getSelectedSlot(): ?string
    {
        return $this->selectedSlot;
    }

    public function setSelectedSlot(?string $slot): self
    {
        $this->selectedSlot = $slot;

        return $this;
    }

    public function isCollaboratorConfirmed(): bool
    {
        return null !== $this->collaboratorConfirmedAt;
    }

    public function isDoctorConfirmed(): bool
    {
        return null !== $this->doctorConfirmedAt;
    }

    public function isFullyConfirmed(): bool
    {
        return $this->isCollaboratorConfirmed() && $this->isDoctorConfirmed();
    }

    public function confirmByCollaborator(): void
    {
        $this->collaboratorConfirmedAt = new \DateTimeImmutable();
    }

    public function confirmByDoctor(): void
    {
        $this->doctorConfirmedAt = new \DateTimeImmutable();
    }
}
