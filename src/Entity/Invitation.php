<?php

namespace App\Entity;

use App\Repository\InvitationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: InvitationRepository::class)]
class Invitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $doctorId;

    #[ORM\Column(length: 255)]
    private string $collabId;

    #[ORM\Column(length: 255)]
    private string $requestStatus;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $requestReason = null;

    #[ORM\Column(length: 255)]
    private string $createdBy;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt;

    #[ORM\OneToMany(mappedBy: 'invitation', targetEntity: TimeSlot::class, cascade: ['persist', 'remove'])]
    private Collection $timeSlots;

    public function __construct()
    {
        $this->timeSlots = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDoctorId(): string
    {
        return $this->doctorId;
    }

    public function setDoctorId(string $id): static
    {
        $this->doctorId = $id;

        return $this;
    }

    public function getCollabId(): string
    {
        return $this->collabId;
    }

    public function setCollabId(string $id): static
    {
        $this->collabId = $id;

        return $this;
    }

    public function getRequestStatus(): string
    {
        return $this->requestStatus;
    }

    public function setRequestStatus(string $status): static
    {
        $this->requestStatus = $status;

        return $this;
    }

    public function getRequestReason(): ?string
    {
        return $this->requestReason;
    }

    public function setRequestReason(?string $reason): static
    {
        $this->requestReason = $reason;

        return $this;
    }

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(string $by): static
    {
        $this->createdBy = $by;

        return $this;
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $date): static
    {
        $this->createdAt = $date;

        return $this;
    }

    public function getTimeSlots(): Collection
    {
        return $this->timeSlots;
    }

    public function addTimeSlot(TimeSlot $slot): static
    {
        if (!$this->timeSlots->contains($slot)) {
            $this->timeSlots->add($slot);
            $slot->setInvitation($this);
        }

        return $this;
    }

    public function removeTimeSlot(TimeSlot $slot): static
    {
        if ($this->timeSlots->removeElement($slot)) {
            if ($slot->getInvitation() === $this) {
                $slot->setInvitation(null);
            }
        }

        return $this;
    }
}
