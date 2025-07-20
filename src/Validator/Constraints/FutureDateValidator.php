<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class FutureDateValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        if (!$constraint instanceof FutureDate) {
            throw new UnexpectedTypeException($constraint, FutureDate::class);
        }

        if (null === $value || '' === $value) {
            return;
        }

        if (!$value instanceof \DateTimeInterface) {
            throw new UnexpectedValueException($value, 'DateTimeInterface');
        }

        $now = new \DateTime('today midnight');

        $value = $value->setTime(0, 0);

        if ($value <= $now) {
            $this->context->buildViolation($constraint->message)
                ->addViolation();
        }
    }
}
