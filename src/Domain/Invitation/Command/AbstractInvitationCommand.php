<?php

declare(strict_types=1);

namespace App\Domain\Invitation\Command;

use Doctrine\ORM\EntityManagerInterface;

abstract class AbstractInvitationCommand implements InvitationCommandInterface
{
    public function __construct(protected EntityManagerInterface $entityManager)
    {
    }
}
