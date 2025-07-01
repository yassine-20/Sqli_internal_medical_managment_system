<?php

namespace App\Entity;

use App\DTO\AppointmentInput;
use App\Enum\VisitType;
use App\Mapper\AppointmentToDtoMapper;
use App\Mapper\FromVisitTypeEnumTransformer;
use App\Repository\AppointmentRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity(repositoryClass: AppointmentRepository::class)]
#[Map(target: AppointmentInput::class)]
class Appointment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Map(target: 'collaborator', transform: AppointmentToDtoMapper::class)]
    private ?string $collaboratorCn = null;

    #[ORM\Column(length: 255)]
    #[Map(target: 'doctor', transform: AppointmentToDtoMapper::class)]
    private ?string $doctor = null;

    #[ORM\Column(enumType: VisitType::class)]
    #[Map(target: 'visitType', transform: FromVisitTypeEnumTransformer::class)]
    private ?VisitType $visitType = null;

    #[ORM\Column]
    #[Map(target: 'visitDate')]
    private ?\DateTime $visitDate = null;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $confirmed = false;

    #[ORM\OneToMany(targetEntity: AppointmentSlot::class, mappedBy: 'appointment', cascade: ['persist', 'remove'])]
    private Collection $slots;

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

    public function getVisitType(): ?VisitType
    {
        return $this->visitType;
    }

    public function setVisitType(VisitType $visitType): static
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

    public function addSlot(AppointmentSlot $slot): static
    {
        if (!$this->slots->contains($slot)) {
            $this->slots->add($slot);
            $slot->setAppointment($this);
        }
        return $this;
    }

    public function removeSlot(AppointmentSlot $slot): static
    {
        if ($this->slots->removeElement($slot)) {
            $slot->setAppointment(null);
        }
        return $this;
    }

    public function getSlots(): Collection
    {
        return $this->slots;
    }
}
