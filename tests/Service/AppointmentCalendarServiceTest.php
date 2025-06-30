<?php

namespace App\Tests\Service;

use App\Entity\Appointment;
use App\Enum\VisitType;
use App\Repository\AppointmentRepository;
use App\Service\AppointmentCalendarService;
use PHPUnit\Framework\TestCase;

class AppointmentCalendarServiceTest extends TestCase
{
    public function testGetCalendarEventsReturnsExpectedFormat()
    {
        // Création d'un faux rendez-vous
        $appointment = new Appointment();
        $appointment->setCollaboratorCn('collab01');
        $appointment->setDoctor('Dr. Strange');
        $appointment->setVisitType(VisitType::Hiring);
        $appointment->setVisitDate(new \DateTime('2025-07-01 10:00:00'));

        // Mock du repository
        $repository = $this->createMock(AppointmentRepository::class);
        $repository->method('findAll')->willReturn([$appointment]);

        // Test du service
        $service = new AppointmentCalendarService($repository);
        $events = $service->getCalendarEvents();

        // Assertions
        $this->assertCount(1, $events);
        $this->assertEquals('Dr. Strange', $events[0]['title']);
        $this->assertEquals('2025-07-01T10:00:00', $events[0]['start']);
        $this->assertEquals('collab01', $events[0]['extendedProps']['collaborator']);
        $this->assertEquals('hiring', $events[0]['extendedProps']['visitType']);
    }
}
