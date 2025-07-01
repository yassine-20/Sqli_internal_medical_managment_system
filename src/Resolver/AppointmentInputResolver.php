<?php

namespace App\Resolver;

use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Appointment\Query\Item\Handler\DoctrineAppointmentGetItemQueryHandler;
use App\DTO\AppointmentInput;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

class AppointmentInputResolver implements ValueResolverInterface
{
    public function __construct(
        #[Autowire(service: DoctrineAppointmentGetItemQueryHandler::class)]
        private AppointmentGetItemQueryHandlerInterface $handler,
    ) {
    }

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $argumentType = $argument->getType();

        if (!$argumentType || !(AppointmentInput::class === $argumentType)) {
            return [];
        }

        $value = $request->attributes->get($argument->getName());

        if (!$value && $argument->getName() === 'appointment') {
            $value = $request->attributes->get('appointmentId');
        }

        if (!\is_string($value)) {
            return [];
        }

        $query = new AppointmentGetByIdentifierQueryGetItem($value);

        /** @var AppointmentInput|null $appointmentEntity */
        $appointment = $this->handler->handle($query);

        if ($appointment && $request->isMethod('POST')) {
            $appointment->action = $request->request->get('action');
        }

        return [$appointment];
    }

}
