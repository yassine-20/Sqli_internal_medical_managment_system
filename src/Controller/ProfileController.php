<?php

declare(strict_types=1);

namespace App\Controller;

use App\Profile\Query\GetMyProfileQuery;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use App\Service\AppointmentHistoryProvider;
use App\Service\UserDataProviderInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(
        UserDataProviderInterface $userDataProvider,
        AppointmentHistoryProvider $appointmentHistoryProvider,
        GetMyProfileQuery $query,
        ProfileQueryHandlerInterface $handler,
    ): Response {
        $user = $userDataProvider->getCurrentUser();

        $email = $user->getEntry()->getAttribute('mail')[0] ?? 'Email non fourni';
        $displayName = $user->getExtraFields()['displayName'] ?? $user->getUserIdentifier();

        $user = $handler->handle($query);

        $appointments = $appointmentHistoryProvider->getPastAppointmentsForEmail($email);

        return $this->render('profile/index.html.twig', [
            'displayName' => $displayName,
            'email' => $email,
            'appointments' => $appointments,
            'user' => $user,
        ]);
    }
}
