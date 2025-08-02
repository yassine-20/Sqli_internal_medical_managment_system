<?php

namespace App\DTO;

use App\Entity\Appointment;

class DashboardAppointmentDTO
{
    public Appointment $entity;
    public string $collaboratorDisplayName;
    public string $doctorDisplayName;

    public function __construct(Appointment $entity, string $doctorDisplayName, string $collaboratorDisplayName)
    {
        $this->entity = $entity;
        $this->doctorDisplayName = $doctorDisplayName;
        $this->collaboratorDisplayName = $collaboratorDisplayName;
    }

    // Proxies pratiques pour Twig (facultatifs mais utiles)
    public function getVisitDate(): \DateTimeInterface
    {
        return $this->entity->getVisitDate();
    }

    public function getVisitType(): string
    {
        return $this->entity->getVisitType()?->value ?? 'Inconnu';
    }
}
