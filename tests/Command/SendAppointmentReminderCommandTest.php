<?php

// tests/Command/SendAppointmentReminderCommandTest.php

namespace App\Tests\Command;

use App\Appointment\Command\SendAppointmentReminderCommand;
use App\DTO\User as UserDto;
use App\Repository\AppointmentRepository;
use App\Service\UserDataProviderInterface;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class SendAppointmentReminderCommandTest extends TestCase
{
    private function makeUserDto(string $displayName, string $mail, string $cn): UserDto
    {
        return new UserDto($displayName, $mail, $cn);
    }

    private function makeAppointment(\DateTime $dt, string $collaboratorCn): object
    {
        // We stub only the two getters we need
        $stub = $this->getMockBuilder(\stdClass::class)
                     ->addMethods(['getVisitDate', 'getCollaboratorCn'])
                     ->getMock();
        $stub->method('getVisitDate')->willReturn($dt);
        $stub->method('getCollaboratorCn')->willReturn($collaboratorCn);

        return $stub;
    }

    /**
     * @dataProvider reminderProvider
     */
    public function testRemindersSent(string $interval, int $numFixtures)
    {
        $now = new \DateTime();
        $appts = [];
        $users = [];

        // build $numFixtures appointments + DTOs
        for ($i = 0; $i < $numFixtures; ++$i) {
            $offsetSpec = match (substr($interval, -1)) {
                'd' => 'P'.(int) substr($interval, 0, -1).'D',
                'h' => 'PT'.(int) substr($interval, 0, -1).'H',
            };
            $dt = (clone $now)->add(new \DateInterval($offsetSpec));
            $cn = "user{$i}";
            $appts[] = $this->makeAppointment($dt, $cn);
            $users[$cn] = $this->makeUserDto("User {$i}", "user{$i}@ex.com", $cn);
        }
        /** @var AppointmentRepository&MockObject $repo */
        $repo = $this->createMock(AppointmentRepository::class);
        $repo->expects($this->once())
             ->method('findByScheduledAt')
             ->willReturn($appts);
        /** @var UserDataProviderInterface&MockObject $up */
        $up = $this->createMock(UserDataProviderInterface::class);
        $up->method('getUserByIdentifier')
           ->willReturnCallback(fn ($cn) => $users[$cn]);
        /** @var MailerInterface&MockObject $mailer */
        $mailer = $this->createMock(MailerInterface::class);
        $mailer->expects($this->exactly($numFixtures))
               ->method('send')
               ->with($this->isInstanceOf(Email::class));

        $app = new Application();
        $app->add(new SendAppointmentReminderCommand($repo, $up, $mailer));
        $tester = new CommandTester($app->find('app:send-appointment-reminders'));

        $exit = $tester->execute(['--interval' => $interval]);
        $this->assertSame(0, $exit);
        $this->assertStringContainsString("Envoyé {$numFixtures} rappel", $tester->getDisplay());
    }

    public function reminderProvider(): array
    {
        return [
            ['7d', 2],
            ['3d', 1],
            ['6h', 3],
        ];
    }

    public function testNoAppointments()
    {
        /** @var AppointmentRepository&MockObject $repo */
        $repo = $this->createMock(AppointmentRepository::class);

        /** @var UserDataProviderInterface&MockObject $up */
        $up = $this->createMock(UserDataProviderInterface::class);

        /** @var MailerInterface&MockObject $mailer */
        $mailer = $this->createMock(MailerInterface::class);

        $app = new Application();
        $app->add(new SendAppointmentReminderCommand($repo, $up, $mailer));
        $tester = new CommandTester($app->find('app:send-appointment-reminders'));

        $exit = $tester->execute(['--interval' => '7d']);
        $this->assertSame(0, $exit);
        $this->assertStringContainsString('Aucun rendez-vous dans +7d.', $tester->getDisplay());
    }

    public function testInvalidInterval()
    {
        /** @var AppointmentRepository&MockObject $repo */
        $repo = $this->createMock(AppointmentRepository::class);

        /** @var UserDataProviderInterface&MockObject $up */
        $up = $this->createMock(UserDataProviderInterface::class);

        /** @var MailerInterface&MockObject $mailer */
        $mailer = $this->createMock(MailerInterface::class);

        $app = new Application();
        $app->add(new SendAppointmentReminderCommand($repo, $up, $mailer));
        $tester = new CommandTester($app->find('app:send-appointment-reminders'));

        $exit = $tester->execute(['--interval' => 'xyz']);
        $this->assertSame(Command::INVALID, $exit);
        $this->assertStringContainsString('Format d’intervalle invalide', $tester->getDisplay());
    }
}
