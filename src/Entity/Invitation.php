<?php

namespace App\Entity;

use AllowDynamicProperties;
use App\Repository\InvitationRepository;
use Doctrine\ORM\Mapping as ORM;

#[AllowDynamicProperties]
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
        $this->token = bin2hex(random_bytes(32));
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getToken(): string
    {
        return $this->token;
    }

    public function setToken(?string $token): self
    {
        $this->token = $token;
        return $this;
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

    public function isExpired(int $hours = 24): bool
    {
        $interval = "+{$hours} hours";
        return new \DateTimeImmutable() > $this->createdAt->modify($interval);
    }

    public function isCollaboratorConfirmed(): bool
    {
        return $this->collaboratorConfirmedAt !== null;
    }

    public function isDoctorConfirmed(): bool
    {
        return $this->doctorConfirmedAt !== null;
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
