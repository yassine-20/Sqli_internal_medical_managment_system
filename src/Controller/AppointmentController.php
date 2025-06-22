<?php

namespace App\Controller;

use App\Entity\Appointment;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AppointmentController extends AbstractController
{
    #[Route('/appointment/{id}', name: 'appointment_show')]
    public function show(Appointment $appointment): Response
    {
        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }




}
