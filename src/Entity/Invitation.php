<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use App\ApiResource\InvitationController;
use App\DTO\Invitation as InvitationDTO;
use App\Mapper\AppointmentToDtoMapper;
use App\Repository\InvitationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints as Assert;

#[ApiResource(
    operations: [
        new Post(
            uriTemplate: '/save_invitation',
            controller: InvitationController::class,
            deserialize: false
        ),
    ]
)]
#[ORM\Entity(repositoryClass: InvitationRepository::class)]
#[Map(target: InvitationDTO::class)]
class Invitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Map(target: 'identifier')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotNull, Assert\NotBlank()]
    #[Map(target: 'doctor', transform: AppointmentToDtoMapper::class)]
    private ?string $doctor = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotNull, Assert\NotBlank()]
    #[Map(target: 'collaborator', transform: AppointmentToDtoMapper::class)]
    private ?string $collaborator = null;

    /**
     * @var Collection<int, TimeSlot>
     */
    #[ORM\OneToMany(targetEntity: TimeSlot::class, mappedBy: 'invitation', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Assert\Valid]
    #[Map(if: false)]
    private Collection $timeSlots;

    #[ORM\Column]
    #[Map(if: false)]
    private \DateTimeImmutable $createdAt; // when RH created this invitation

    #[ORM\Column(nullable: true)]
    #[Map(if: false)]
    private ?\DateTimeImmutable $collaboratorConfirmedAt = null;

    #[ORM\Column(nullable: true)]
    #[Map(if: false)]
    private ?\DateTimeImmutable $doctorConfirmedAt = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    #[Map(if: false)]
    private ?\DateTimeImmutable $lastReminderSentAt = null;

    #[ORM\Column(nullable: true)]
    private ?bool $confirmedByCollaborator = null;

    #[ORM\Column(nullable: true)]
    private ?bool $confirmedByDoctor = null; // When the last reminder was sent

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

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getCollaboratorConfirmedAt(): ?\DateTimeImmutable
    {
        return $this->collaboratorConfirmedAt;
    }

    public function getDoctorConfirmedAt(): ?\DateTimeImmutable
    {
        return $this->doctorConfirmedAt;
    }

    public function isEditable(): bool
    {
        $now = new \DateTimeImmutable();

        $noOneConfirmed = null === $this->collaboratorConfirmedAt && null === $this->doctorConfirmedAt;

        $timeSlots = $this->getTimeSlots();
        $hasFutureTimeSlot = false;

        foreach ($timeSlots as $slot) {
            $slotDate = $slot->getDay();
            $slotStartTime = $slot->getStartTime();

            $dateTimeString = $slotDate->format('Y-m-d').' '.$slotStartTime->format('H:i:s');
            $slotDateTime = new \DateTimeImmutable($dateTimeString);

            if ($slotDateTime > $now) {
                $hasFutureTimeSlot = true;
                break;
            }
        }

        return $noOneConfirmed && $hasFutureTimeSlot;
    }

    public function getLastReminderSentAt(): ?\DateTimeImmutable
    {
        return $this->lastReminderSentAt;
    }

    public function setLastReminderSentAt(?\DateTimeImmutable $lastReminderSentAt): self
    {
        $this->lastReminderSentAt = $lastReminderSentAt;

        return $this;
    }

    public function getFuturScheduledTimeSlots(): Collection
    {
        return $this->timeSlots->filter(function (TimeSlot $timeSlot) {
            return $timeSlot->getDay() > new \DateTime();
        });
    }

    public function isConfirmedByCollaborator(): ?bool
    {
        return $this->confirmedByCollaborator;
    }

    public function setConfirmedByCollaborator(?bool $confirmedByCollaborator): static
    {
        $this->confirmedByCollaborator = $confirmedByCollaborator;

        return $this;
    }

    public function isConfirmedByDoctor(): ?bool
    {
        return $this->confirmedByDoctor;
    }

    public function setConfirmedByDoctor(?bool $confirmedByDoctor): static
    {
        $this->confirmedByDoctor = $confirmedByDoctor;

        return $this;
    }
}
