<?php


namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/user/dashboard', name: 'user_dashboard')]
class UserDashboardController extends AbstractController
{
    public function __invoke(): Response
    {
        return $this->render('dashboard/user.html.twig');
    }

    
}
