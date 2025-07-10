<?php



namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/doctor/dashboard', name: 'doctor_dashboard')]
class DoctorDashboardController extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('dashboard/doctor.html.twig');
    }
}



