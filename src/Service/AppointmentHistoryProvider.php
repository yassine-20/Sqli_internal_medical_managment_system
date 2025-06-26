<?php

// src/Service/AppointmentHistoryProvider.php

namespace App\Service;

use App\Repository\AppointmentRepository;
use App\Repository\CollaboratorRepository;

class AppointmentHistoryProvider
{
    public function __construct(
        private AppointmentRepository $appointmentRepository,
        private CollaboratorRepository $collaboratorRepository,
    ) {
    }

    public function getPastAppointmentsForEmail(string $email): array
    {
        $collaborator = $this->collaboratorRepository->findOneBy(['email' => $email]);

        if (!$collaborator) {
            return [];
        }

        return $this->appointmentRepository->findPastAppointmentsByCollaborator($collaborator);
    }
}
