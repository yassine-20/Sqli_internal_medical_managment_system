<?php

namespace App\Interface;

use App\Entity\Appointment;

interface AppointmentServiceInterface
{
    public function prepareFormData(): array;
    public function saveAppointment(Appointment $appointment): void;
}