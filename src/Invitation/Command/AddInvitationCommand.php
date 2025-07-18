<?php

namespace App\Invitation\Command;

use App\DTO\Invitation as InvitationDTO;
use App\Entity\Invitation as InvitationEntity;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;

class AddInvitationCommand
{
    private EntityManagerInterface $em;
    private ObjectMapperInterface $mapper;

    public function __construct(EntityManagerInterface $em, ObjectMapperInterface $mapper)
    {
        $this->em = $em;
        $this->mapper = $mapper;
    }

    public function execute(InvitationDTO $invitationDto): void
    {
        // TODO: add validation (e.g., slot overlaps, availability)

        // Map DTO to entity, including timeSlots collection
        $invitationEntity = $this->mapper->map($invitationDto, InvitationEntity::class);

        $this->em->persist($invitationEntity);
        $this->em->flush();
    }
}
