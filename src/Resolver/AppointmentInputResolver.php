<?php

namespace App\Resolver;

use App\Appointment\Query\Item\AppointmentGetByIdentifierQueryGetItem;
use App\Appointment\Query\Item\Handler\AppointmentGetItemQueryHandlerInterface;
use App\Appointment\Query\Item\Handler\DoctrineAppointmentGetItemQueryHandler;
use App\DTO\Appointment as AppointmentDTO;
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

    /**
     * @param Request $request
     * @param ArgumentMetadata $argument
     *
     * @return AppointmentDTO[]
     */
    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $argumentType = $argument->getType();

        if (!$argumentType || !(AppointmentDTO::class === $argumentType)) {
            return [];
        }

        $value = $request->attributes->get($argument->getName());

        if (!\is_string($value)) {
            return [];
        }

        $query = new AppointmentGetByIdentifierQueryGetItem($value);

        $appointment = $this->handler->handle($query);

        return [$appointment];
    }
}
