<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

/**
 * @Annotation
 */
class RequireDeclineReasonIfDeclined extends Constraint
{
    public string $message = 'Veuillez fournir une raison de refus.';
}
