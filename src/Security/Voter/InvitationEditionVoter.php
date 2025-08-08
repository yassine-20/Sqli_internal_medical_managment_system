<?php

namespace App\Security\Voter;

use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation as InvitationEntity;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;

final class InvitationEditionVoter extends Voter
{
    public function __construct(private readonly Security $security)
    {
    }

    protected function supports(string $attribute, mixed $subject): bool
    {
        return ($subject instanceof InvitationEntity | $subject instanceof InvitationDTO) && 'CAN_EDIT_INVITATION' === $attribute;
    }

    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        if (!$this->security->isGranted('ROLE_HR')) {
            return false;
        }

        return $this->doVote($subject);
    }

    private function doVote(InvitationEntity|InvitationDTO $invitation): bool
    {
        return match (true) {
            $invitation instanceof InvitationEntity => $this->doVoteOnEntity($invitation),
            $invitation instanceof InvitationDTO => $this->doVoteOnDto($invitation),
            default => false,
        };
    }

    private function doVoteOnEntity(InvitationEntity $invitation): bool
    {
        if (true === $invitation->isConfirmed()) {
            return false;
        }

        return true === $invitation->isPending();
    }

    private function doVoteOnDto(InvitationDTO $invitation): bool
    {
        if (true === $invitation->isConfirmed()) {
            return false;
        }

        return true === $invitation->isPending();
    }
}
