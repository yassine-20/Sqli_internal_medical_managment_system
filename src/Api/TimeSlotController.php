<?php

namespace App\Api;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class TimeSlotController extends AbstractController
{
    #[Route('/save-timeslots', name: 'save_timeslots', methods: ['POST'])]
    public function saveTimeslots(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        dump($data);

        return $this->json(['status' => 'received']);
    }
}
