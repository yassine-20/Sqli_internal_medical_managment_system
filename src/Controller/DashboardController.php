<?php

namespace App\Controller;

use App\DTO\AppointmentInput;
use App\Profile\Query\GetUserProfileQuery;
use App\Profile\Query\Handler\GetUserFromLdapQueryHandler;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(
        #[Autowire(service: GetUserFromLdapQueryHandler::class)]
        ProfileQueryHandlerInterface $handler,
    ): Response {
        $appointment = new AppointmentInput();

        $user = $handler->handle(new GetUserProfileQuery('oelamrani'));
        dd($user);
        return $this->render('dashboard/index.html.twig');
    }
}
