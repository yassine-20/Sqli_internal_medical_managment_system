<?php

declare(strict_types=1);

namespace App\Security\Voter;

use App\Entity\Invitation;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AuthorizationCheckerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

class IsInvitationConfirmationOwner extends Voter
{
    public function __construct(private AuthorizationCheckerInterface $authorizationChecker)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return 'IS_INVITATION_OWNER' === $attribute && $subject instanceof Invitation;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        $user = $token->getUser();

        if (null === $user) {
            return false;
        }

        if (!$this->authorizationChecker->isGranted('ROLE_COLLABORATOR')) {
            return false;
        }

        /** @var Invitation $invition */
        $invitation = $subject;

        if ($invitation->getCollaborator() !== $user->getUserIdentifier()) {
            return false;
        }

        return true;
    }
}
