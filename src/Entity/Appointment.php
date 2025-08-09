<?php

namespace App\Entity;

use App\DTO\Appointment as AppointmentDto;
use App\Enum\VisitType;
use App\Mapper\AppointmentToDtoMapper;
use App\Mapper\FromVisitTypeEnumTransformer;
use App\Mapper\Transform\AttachmentToArrayTransformer;
use App\Mapper\Transform\EndTimeTransformer;
use App\Mapper\Transform\StartTimeTransformer;
use App\Mapper\Transform\TimeSlotToDayTransformer;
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

    #[ORM\Column(type: 'boolean', options: ['default' => false], nullable: true)]

    private ?bool $confirmed = false;

    #[ORM\OneToOne(mappedBy: 'appointment', targetEntity: Report::class, cascade: ['persist', 'remove'])]
    private ?Report $report = null;

    #[ORM\Column(length: 20)]
    private ?string $status = 'pending';

    #[ORM\Column(type: 'boolean', nullable: true)]
    private ?bool $isPresent = true;

    #[ORM\OneToOne(targetEntity: TimeSlot::class)]
    #[ORM\JoinColumn(name: 'time_slot_id', referencedColumnName: 'id')]
    #[Map(target: 'startTime', transform: StartTimeTransformer::class)]
    #[Map(target: 'endTime', transform: EndTimeTransformer::class)]
    #[Map(target: 'day', transform: TimeSlotToDayTransformer::class)]
    private ?TimeSlot $timeSlot = null;

    #[ORM\Column(type: 'text', nullable: true)]
    #[Map(target: 'modificationReason')]
    private ?string $modificationReason = null;

    #[ORM\OneToMany(mappedBy: 'appointment', targetEntity: AppointmentAttachment::class, cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[Map(target: 'attachments', transform: AttachmentToArrayTransformer::class)]
    private Collection $attachments;

    public function getModificationReason(): ?string
    {
        return $this->modificationReason;
    }

    public function setModificationReason(?string $modificationReason): static
    {
        $this->modificationReason = $modificationReason;

        return $this;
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

    public function getTimeSlot(): ?TimeSlot
    {
        return $this->timeSlot;
    }

    public function setTimeSlot(?TimeSlot $timeSlot): self
    {
        $this->timeSlot = $timeSlot;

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

    public function isConfirmed(): bool
    {
        return $this->confirmed;
    }

    public function setConfirmed(bool $confirmed): static
    {
        $this->confirmed = $confirmed;

        return $this;
    }

    public function getReport(): ?Report
    {
        return $this->report;
    }

    public function setReport(?Report $report): static
    {
        if (null !== $report && $report->getAppointment() !== $this) {
            $report->setAppointment($this);
        }

        $this->report = $report;

        return $this;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(string $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getIsPresent(): ?bool
    {
        return $this->isPresent;
    }

    public function setIsPresent(?bool $isPresent): self
    {
        $this->isPresent = $isPresent;

        return $this;
    }

    public function __construct()
    {
        $this->attachments = new ArrayCollection();
    }

    public function getAttachments(): Collection
    {
        return $this->attachments;
    }

    public function addAttachment(AppointmentAttachment $attachment): static
    {
        if (!$this->attachments->contains($attachment)) {
            $this->attachments[] = $attachment;
            $attachment->setAppointment($this);
        }

        return $this;
    }

    public function removeAttachment(AppointmentAttachment $attachment): static
    {
        if ($this->attachments->removeElement($attachment)) {
            if ($attachment->getAppointment() === $this) {
                $attachment->setAppointment(null);
            }
        }

        return $this;
    }
}
