<?php

namespace App\Entity;

use App\Repository\InvitationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: InvitationRepository::class)]
class Invitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotNull, Assert\NotBlank()]
    private ?string $doctor = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotNull, Assert\NotBlank()]
    private ?string $collaborator = null;

    /**
     * @var Collection<int, TimeSlot>
     */
    #[ORM\OneToMany(targetEntity: TimeSlot::class, mappedBy: 'invitation', orphanRemoval: true)]
    #[Assert\Valid]
    private Collection $timeSlots;

    #[ORM\Column]
    private \DateTimeImmutable $createdAt; // when RH created this invitation

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $collaboratorConfirmedAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $doctorConfirmedAt = null;

    public function __construct()
    {
        $this->timeSlots = new ArrayCollection();
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDoctor(): ?string
    {
        return $this->doctor;
    }

    public function setDoctor(string $doctor): static
    {
        $this->doctor = $doctor;

        return $this;
    }

    public function getCollaborator(): ?string
    {
        return $this->collaborator;
    }

    public function setCollaborator(string $collaborator): static
    {
        $this->collaborator = $collaborator;

        return $this;
    }

    /**
     * @return Collection<int, TimeSlot>
     */
    public function getTimeSlots(): Collection
    {
        return $this->timeSlots;
    }

    public function addTimeSlot(TimeSlot $timeSlot): static
    {
        if (!$this->timeSlots->contains($timeSlot)) {
            $this->timeSlots->add($timeSlot);
            $timeSlot->setInvitation($this);
        }

        return $this;
    }

    public function removeTimeSlot(TimeSlot $timeSlot): static
    {
        if ($this->timeSlots->removeElement($timeSlot)) {
            // set the owning side to null (unless already changed)
            if ($timeSlot->getInvitation() === $this) {
                $timeSlot->setInvitation(null);
            }
        }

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
