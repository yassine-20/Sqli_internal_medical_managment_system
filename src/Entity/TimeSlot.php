<?php

namespace App\Entity;

use App\DTO\ConfirmedTimeSlot as ConfirmedTimeSlotDTO;
use App\DTO\TimeSlot as TimeSlotDTO;
use App\Repository\TimeSlotRepository;
use App\Validator\Constraints\FutureDate;
use App\Validator\Constraints\OverlapConstraint;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TimeSlotRepository::class)]
#[Map(target: TimeSlotDTO::class)]
#[Map(target: ConfirmedTimeSlotDTO::class)]
#[OverlapConstraint]
class TimeSlot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Map(target: 'identifier')]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull, Assert\NotBlank(), FutureDate]
    #[Map(target: 'selectDay')]
    #[Map(target: 'day')]
    private ?\DateTime $day = null;

    #[ORM\Column()]
    #[Assert\NotNull, Assert\NotBlank()]
    #[Map(target: 'type')]
    private ?string $type = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Assert\NotNull, Assert\NotBlank(), Assert\Type('DateTime')]
    #[Map(target: 'startTime')]
    #[Map(target: 'fromTime')]
    private ?\DateTime $startTime = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Map(if: false)]
    #[Assert\NotNull, Assert\NotBlank(), Assert\Type('DateTime')]
    #[Map(target: 'endTime')]
    #[Map(target: 'toTime')]
    private ?\DateTime $endTime = null;

    #[ORM\ManyToOne(inversedBy: 'timeSlots')]
    #[ORM\JoinColumn(nullable: false)]
    #[Map(if: false)]
    #[Ignore]
    private ?Invitation $invitation = null;

    #[ORM\Column(nullable: true)]
    #[Map(if: false)]
    private ?bool $confirmedByCollaborator = null;

    #[ORM\Column(nullable: true)]
    #[Map(if: false)]
    private ?bool $confirmedByDoctor = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $declineReason = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDay(): ?\DateTime
    {
        return $this->day;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setDay(\DateTime $day): static
    {
        $this->day = $day;

        return $this;
    }

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTime $time): static
    {
        $this->startTime = $time;

        return $this;
    }

    public function getEndTime(): ?\DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(\DateTime $endTime): static
    {
        $this->endTime = $endTime;

        return $this;
    }

    public function setType(?string $type): void
    {
        $this->type = $type;
    }

    public function getInvitation(): ?Invitation
    {
        return $this->invitation;
    }

    public function setInvitation(?Invitation $invitation): static
    {
        $this->invitation = $invitation;

        return $this;
    }

    #[Assert\Callback()]
    public function checkTimeSlots(ExecutionContextInterface $context): void
    {
        if ($this->startTime > $this->endTime) {
            $context->buildViolation("L'heure ici n'est pas valide.")
                ->atPath('startTime')
                ->addViolation();
        }
    }

    public function isConfirmedByCollaborator(): bool
    {
        return true === $this->confirmedByCollaborator;
    }

    public function setConfirmedByCollaborator(?bool $confirmedByCollaborator): static
    {
        $this->confirmedByCollaborator = $confirmedByCollaborator;

        return $this;
    }

    public function isConfirmedByDoctor(): bool
    {
        return true === $this->confirmedByDoctor;
    }

    public function setConfirmedByDoctor(?bool $confirmedByDoctor): static
    {
        $this->confirmedByDoctor = $confirmedByDoctor;

        return $this;
    }

    public function getDeclineReason(): ?string
    {
        return $this->declineReason;
    }

    public function setDeclineReason(?string $declineReason): static
    {
        $this->declineReason = $declineReason;

        return $this;
    }

    public function needsCollboratorConfirmation(): bool
    {
        return null === $this->confirmedByCollaborator;
    }

    public function hasBeenConfirmedByCollaborator(): bool
    {
        return true === $this->confirmedByCollaborator;
    }
}
