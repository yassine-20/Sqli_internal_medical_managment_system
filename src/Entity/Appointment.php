<?php

namespace App\Entity;

use App\DTO\Appointment as AppointmentDto;
use App\Enum\VisitType;
use App\Mapper\AppointmentToDtoMapper;
use App\Mapper\FromVisitTypeEnumTransformer;
use App\Repository\AppointmentRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[ORM\Entity(repositoryClass: AppointmentRepository::class)]
#[Map(target: AppointmentDto::class)]
class Appointment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Map(target: 'identifier')]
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

    #[ORM\Column(type: 'boolean', options: ['default' => false], nullable: true)]
    private ?bool $confirmed = false;

    #[ORM\OneToMany(mappedBy: 'appointment', targetEntity: Invitation::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    private Collection $invitations;

    public function __construct()
    {
        $this->invitations = new ArrayCollection();
    }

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

    /**
     * @return Collection|Invitation[]
     */
    public function getInvitations(): Collection
    {
        return $this->invitations;
    }

    public function addInvitation(Invitation $invitation): static
    {
        if (!$this->invitations->contains($invitation)) {
            $this->invitations->add($invitation);
            $invitation->setAppointment($this);
        }

        return $this;
    }

    public function removeInvitation(Invitation $invitation): static
    {
        if ($this->invitations->removeElement($invitation)) {
            if ($invitation->getAppointment() === $this) {
                $invitation->setAppointment(null);
            }
        }

        return $this;
    }
}
