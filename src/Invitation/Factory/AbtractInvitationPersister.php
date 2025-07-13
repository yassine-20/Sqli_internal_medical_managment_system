<?php

declare(strict_types=1);

namespace App\Invitation\Factory;

use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation as InvitationEntity;
use Doctrine\ORM\EntityManagerInterface;

abstract class AbtractInvitationPersister
{
    public function __construct(private EntityManagerInterface $manager)
    {
    }

    abstract public function createInvitation(InvitationDTO $input): InvitationEntity;

    public function persist(InvitationDTO $input): void
    {
        $output = $this->createInvitation($input);

        /*$this->manager->persist($output);
        $this->manager->flush();*/
    }
}
