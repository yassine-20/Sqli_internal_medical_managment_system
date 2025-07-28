<?php

declare(strict_types=1);

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute(\Attribute::TARGET_CLASS)]
class OverlapConstraint extends Constraint
{
    public string $message = 'time slots overlaps with a timeslot for the same doctor.';

    public function getTargets(): string|array
    {
        return self::CLASS_CONSTRAINT;
    }
}
