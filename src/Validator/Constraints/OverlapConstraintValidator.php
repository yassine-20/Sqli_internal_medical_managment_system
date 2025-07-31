<?php

declare(strict_types=1);

namespace App\Validator\Constraints;

use App\Entity\TimeSlot as TimeSlotEntity;
use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class OverlapConstraintValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$value instanceof TimeSlotEntity) {
            throw new UnexpectedValueException($value, TimeSlotEntity::class);
        }

        if (!$constraint instanceof OverLapConstraint) {
            throw new UnexpectedValueException($constraint, OverlapConstraint::class);
        }

        /*
         * @todo: add logic here to check overlaping
         * @see src/ApiResource/InvitationController.php:40
         */
    }
}
