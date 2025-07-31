<?php

declare(strict_types=1);

namespace App\Security\Voter;

use App\Entity\Invitation;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class AllowDoctorToConfirm extends Voter
{
    public function __construct(private AuthorizationCheckerInterface $authorizationChecker)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return 'HAS_ABILITY_TO_CONFIRM' === $attribute && $subject instanceof Invitation;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (null === $user) {
            return false;
        }

        if (!$this->authorizationChecker->isGranted('ROLE_DOCTOR')) {
            return false;
        }

        /** @var Invitation $invitation */
        $invitation = $subject;

        if ($invitation->getDoctor() !== $user->getUserIdentifier()) {
            return false;
        }

        return true;
    }
}
