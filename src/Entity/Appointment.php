<?php

namespace App\Entity;

use App\Repository\AppointmentRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AppointmentRepository::class)]
class Appointment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $collaboratorCn = null;

    #[ORM\Column(length: 255)]
    private ?string $doctor = null;

    #[ORM\Column(length: 255)]
    private ?string $visitType = null;

    #[ORM\Column]
    private ?\DateTime $visitDate = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $confirmed = false;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCollaboratorCn(): ?string
    {
        return $this->collaboratorCn;
    }

    public function setCollaboratorCn(?string $cn): static
    {
        $this->collaboratorCn = $cn;

        return $this;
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

    public function getVisitType(): ?string
    {
        return $this->visitType;
    }

    public function setVisitType(string $visitType): static
    {
        $this->visitType = $visitType;

        return $this;
    }

    public function getVisitDate(): ?\DateTime
    {
        return $this->visitDate;
    }

    public function setVisitDate(\DateTime $visitDate): static
    {
        $this->visitDate = $visitDate;

        return $this;
    }

    public function isConfirmed(): bool
    {
        return $this->confirmed;
    }

    public function setConfirmed(bool $confirmed): static
    {
        $this->confirmed = $confirmed;

        return $this;
    }
}
