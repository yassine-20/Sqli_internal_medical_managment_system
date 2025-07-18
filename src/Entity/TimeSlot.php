<?php

namespace App\Entity;

use App\Repository\TimeSlotRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TimeSlotRepository::class)]
class TimeSlot
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Invitation::class, inversedBy: 'timeSlots')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Invitation $invitation = null;

    #[ORM\Column(type: 'date')]
    private \DateTimeInterface $date;

    #[ORM\Column(type: 'time')]
    private \DateTimeInterface $startTime;

    #[ORM\Column(type: 'time')]
    private \DateTimeInterface $endTime;

    #[ORM\Column(type: 'boolean')]
    private bool $isConfirmedByCollab = false;

    #[ORM\Column(type: 'boolean')]
    private bool $isConfirmedByMed = false;

    #[ORM\OneToMany(mappedBy: 'timeSlot', targetEntity: Appointment::class)]
    private Collection $appointments;

    public function __construct()
    {
        $this->appointments = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getDate(): \DateTimeInterface
    {
        return $this->date;
    }

    public function setDate(\DateTimeInterface $date): static
    {
        $this->date = $date;

        return $this;
    }

    public function getStartTime(): \DateTimeInterface
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTimeInterface $start): static
    {
        $this->startTime = $start;

        return $this;
    }

    public function getEndTime(): \DateTimeInterface
    {
        return $this->endTime;
    }

    public function setEndTime(\DateTimeInterface $end): static
    {
        $this->endTime = $end;

        return $this;
    }

    public function isConfirmedByCollab(): bool
    {
        return $this->isConfirmedByCollab;
    }

    public function setConfirmedByCollab(bool $value): static
    {
        $this->isConfirmedByCollab = $value;

        return $this;
    }

    public function isConfirmedByMed(): bool
    {
        return $this->isConfirmedByMed;
    }

    public function setConfirmedByMed(bool $value): static
    {
        $this->isConfirmedByMed = $value;

        return $this;
    }

    public function getAppointments(): Collection
    {
        return $this->appointments;
    }
}
