<?php

namespace App\Controller;

use App\Form\Type\AppointmentFilterType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CalendarController extends AbstractController
{
    #[Route('/calendar', name: 'app_calendar')]
    public function index(): Response
    {
        $form = $this->createForm(AppointmentFilterType::class);

        return $this->render('hr/calendar/index.html.twig', [
            'form' => $form,
        ]);
    }
}
