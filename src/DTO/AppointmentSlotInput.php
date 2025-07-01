<?php

namespace App\DTO;

class AppointmentSlotInput
{
    public ?\DateTimeInterface $startDate = null;
    public ?\DateTimeInterface $endDate = null;
}