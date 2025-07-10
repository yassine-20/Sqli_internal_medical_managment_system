<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;

class LoginRedirectController extends AbstractController
{
    #[Route('/redirect-by-role', name: 'redirect_by_role')]
    public function __invoke(AuthorizationCheckerInterface $auth): RedirectResponse
    {
        return match (true) {
            $auth->isGranted('ROLE_ADMIN') => $this->redirectToRoute('admin_dashboard'),
            $auth->isGranted('ROLE_DOCTOR') => $this->redirectToRoute('doctor_dashboard'),
            $auth->isGranted('ROLE_USER') => $this->redirectToRoute('user_dashboard'),
            default => $this->redirectToRoute('app.home'),
        };
    }
}
