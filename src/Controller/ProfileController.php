<?php

declare(strict_types=1);

namespace App\Controller;

use App\Appointment\Query\Collection\GetUserAppointmentsHistoryQuery;
use App\Appointment\Query\Collection\Handler\AppointmentsCollectionQueryHandlerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(
        AppointmentsCollectionQueryHandlerInterface $appointmentsHandler,
        #[CurrentUser] UserInterface $user,
    ): Response {
        $appointments = $appointmentsHandler->handle(new GetUserAppointmentsHistoryQuery($user->getUserIdentifier()));

        return $this->render('profile/index.html.twig', [
            'appointments' => $appointments,
            'user' => $user,
        ]);
    }
}
