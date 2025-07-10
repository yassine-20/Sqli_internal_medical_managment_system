<?php


namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/dashboard', name: 'admin_dashboard')]
class AdminDashboardController extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('dashboard/admin.html.twig');
    }
}

