<?php

namespace App\ApiResource;

use App\Domain\Invitation\Command\CreateInvitationCommand;
use App\Domain\Invitation\Command\Handler\InvitationCommandHandlerInterface;
use App\Entity\Invitation;
use App\Enum\VisitType;
use App\Repository\TimeSlotRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class InvitationController extends AbstractController
{
    public function __invoke(
        Request $request,
        CreateInvitationCommand $invitationCommand,
        InvitationCommandHandlerInterface $handler,
        //       #[Autowire(CreateInvitationCommand::class)] InvitationCommandInterface $invitationCommand, TODO: replace with these
        //       #[Autowire(DefaultInvitationCommandHandler::class)] InvitationCommandHandlerInterface $handler,
        TimeSlotRepository $timeSlotRepository,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (empty($data['invitation']['collaborator']) || empty($data['invitation']['doctor']) || empty($data['invitation']['timeSlots'])) {
            return $this->json(['status' => 'error', 'message' => 'Missing required data'], 400);
        }

        $invitation = new Invitation();
        $invitation->setCollaborator($data['invitation']['collaborator']);
        $invitation->setDoctor($data['invitation']['doctor']);

        foreach ($data['invitation']['timeSlots'] as $slotData) {
            $day = new \DateTime($slotData['day']);
            $startTime = new \DateTime($slotData['startTime']);
            $endTime = new \DateTime($slotData['endTime']);

            // validate timeslots before inserting
            if ($timeSlotRepository->isTimeSlotOverlapping($day, $startTime, $endTime)) {
                continue; // Already exists, skip
            }

            $timeSlot = new \App\Entity\TimeSlot(); // TODO =========== Should be DTO ==============
            $timeSlot->setDay($day);
            $timeSlot->setStartTime($startTime);
            $timeSlot->setEndTime($endTime);
            $timeSlot->setType(VisitType::valueFromLabel($slotData['type'])); // stores key

            $invitation->addTimeSlot($timeSlot);
        }

        $handler->handle($invitationCommand, $invitation);

        return $this->json(['status' => 'received']);
    }
}
