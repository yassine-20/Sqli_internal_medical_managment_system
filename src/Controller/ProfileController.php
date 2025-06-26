<?php

declare(strict_types=1);

namespace App\Controller;

use App\Profile\Query\GetMyProfileQuery;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use App\Service\AppointmentHistoryProvider;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Ldap\Security\LdapUser;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('IS_AUTHENTICATED_FULLY')]
class ProfileController extends AbstractController
{
    #[Route('/profile', name: 'app_profile')]
    public function index(
        AppointmentHistoryProvider $appointmentHistoryProvider,
        GetMyProfileQuery $query,
        ProfileQueryHandlerInterface $handler,
    ): Response {
        $user = $handler->handle($query);
        dd($user);
        $appointments = $appointmentHistoryProvider->getPastAppointmentsForEmail($email);

        return $this->render('profile/index.html.twig', [
            'displayName' => $displayName,
            'email' => $email,
            'appointments' => $appointments,
            'user' => $user,
        ]);
    }
}
