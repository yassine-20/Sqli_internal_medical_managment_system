<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;

#[\Attribute] class FutureDate extends Constraint
{
    public string $message = 'La date ne peut pas etre dans le passé. Veuillez selectionner une date future';
}
