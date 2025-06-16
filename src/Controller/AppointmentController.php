<?php

namespace App\Controller;

use App\Entity\Appointment;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


#[Route('/appointment',name: 'app.appointment.')]
class AppointmentController extends AbstractController
{

    #[Route('/appointment/{id}', name: 'appointment_show')]
    public function show(Appointment $appointment): Response
    {
        return $this->render('hr/appointment/show.html.twig', [
            'appointment' => $appointment,
        ]);
    }


    #[Route('/add',name:"add")]
    public function addAppointment():Response{

        $collaborators = ['Abderrahmane Salmi', 'Oussama El Amrani', 'Anass Aouissi', 'Yassine Tbibi', 'Issam Khadiri'];
        $doctors = ['Amine Khaldi', 'Oussama Belkadi', 'Yassine Benali'];

        return $this->render('hr/appointment/add_appointment.html.twig',[
            'collaborators' => $collaborators,
            'doctors' => $doctors,
        ]);
    }
}
