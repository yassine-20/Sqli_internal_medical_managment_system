<?php

declare(strict_types=1);

namespace App\Controller;

use App\Appointment\Query\Collection\GetUserAppointmentsHistoryQuery;
use App\Appointment\Query\Collection\Handler\UserAppointmentsCollectionQueryHandler;
use App\Appointment\Query\Collection\Handler\UserAppointmentsCollectionQueryHandlerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(
        #[Autowire(service: UserAppointmentsCollectionQueryHandler::class)]
        UserAppointmentsCollectionQueryHandlerInterface $appointmentsHandler,
        #[CurrentUser] UserInterface $user,
    ): Response {
        $query = new GetUserAppointmentsHistoryQuery($user->getUserIdentifier());

        $appointments = $appointmentsHandler->handle($query);

        return $this->render('profile/index.html.twig', [
            'appointments' => $appointments,
            'user' => $user,
        ]);
    }
}
