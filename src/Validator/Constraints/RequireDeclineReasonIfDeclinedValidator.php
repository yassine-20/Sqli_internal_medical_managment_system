<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Form\FormInterface;

class RequireDeclineReasonIfDeclinedValidator extends ConstraintValidator
{
    public function validate($value, Constraint $constraint): void
    {
        $form = $this->context->getRoot(); 

        if (!$form instanceof FormInterface) {
            return;
        }

        if ($form->get('decline')->isClicked()) {
            if (empty($value) || trim($value) === '') {
                $this->context->buildViolation($constraint->message)
                    ->addViolation();
            }
        }
    }
}
