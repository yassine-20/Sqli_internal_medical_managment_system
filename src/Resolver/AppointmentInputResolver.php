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
        if (AppointmentInput::class === $argument->getType()) {
            yield new AppointmentInput();
        }
    }
}
