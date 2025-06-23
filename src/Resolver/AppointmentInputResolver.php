<?php

namespace App\Resolver;

use App\DTO\AppointmentInput;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Controller\ValueResolverInterface;
use Symfony\Component\HttpKernel\ControllerMetadata\ArgumentMetadata;

class AppointmentInputResolver implements ValueResolverInterface
{

    public function resolve(Request $request, ArgumentMetadata $argument): iterable
    {
        $argumentType = $argument->getType();

        if ($argumentType !== AppointmentInput::class) {
            return [];
        }

        // Get the argument's value
        $value = $request->attributes->get($argument->getName());


        if (!\is_string($value)) {
            return [];
        }

        // $value = the id of the Appointment
        // call here the repository
        // construct the AppointmentInput instance somehow
        $appointmentDTO = new AppointmentInput();
        $appointmentDTO->visitDate = new \DateTime();

        return [$appointmentDTO];
    }
}
