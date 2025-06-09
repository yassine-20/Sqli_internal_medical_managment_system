<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\AppointmentRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HRController extends AbstractController
{
    #[Route('/hr')]
    public function index(): Response
    {
        return $this->render('hr/index.html.twig');
    }

    #[Route('/hr/calendar', name: 'hr_calendar')]
    public function calendar(AppointmentRepository $appointmentRepository): Response
    {
        $appointments = $appointmentRepository->findAllOrderedByDate();
        return $this->render('hr/calendar/index.html.twig', [
            'appointments' => $appointments,
        ]);
    }
}