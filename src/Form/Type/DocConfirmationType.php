<?php

namespace App\Form\Type;

use App\Entity\TimeSlot;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class DocConfirmationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('confirm', SubmitType::class, [
                'label' => 'Confirmer',
                'attr' => ['class' => 'btn btn-success'],
            ])
            ->add('decline_reason', TextareaType::class, [
                'label' => 'Raison du refus (obligatoire si refus)',
                'required' => false, 
                'constraints' => [
                    new Assert\NotBlank(groups:  ['visit_declined_group']),
                    new Assert\NotNull(groups:  ['visit_declined_group']),
                ],
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 3,
                    'placeholder' => 'Veuillez indiquer la raison de votre refus...',
                ],
            ])
            ->add('decline', SubmitType::class, [
                'label' => 'Refuser',
                'attr' => ['class' => 'btn btn-danger'],
                'validation_groups' => ['visit_declined_group'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TimeSlot::class,
        ]);
    }
}
