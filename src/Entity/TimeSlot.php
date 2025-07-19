<?php

namespace App\Entity;

use App\Repository\TimeSlotRepository;
use App\Validator\Constraints\FutureDate;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Context\ExecutionContextInterface;

#[ORM\Entity(repositoryClass: TimeSlotRepository::class)]
class TimeSlot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::DATE_MUTABLE)]
    #[Assert\NotNull, Assert\NotBlank(), FutureDate]
    private ?\DateTime $day = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Assert\NotNull, Assert\NotBlank(), Assert\Type('DateTime')]
    private ?\DateTime $startTime = null;

    #[ORM\Column(type: Types::TIME_MUTABLE)]
    #[Assert\NotNull, Assert\NotBlank(), Assert\Type('DateTime')]
    private ?\DateTime $endTime = null;

    #[ORM\ManyToOne(inversedBy: 'timeSlots')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Invitation $invitation = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getDay(): ?\DateTime
    {
        return $this->day;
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
}
