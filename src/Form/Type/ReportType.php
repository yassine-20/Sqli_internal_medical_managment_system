<?php

namespace App\Form\Type;

use App\DTO\Report;
use FOS\CKEditorBundle\Form\Type\CKEditorType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('content', CKEditorType::class, [
                'label' => 'Rapport',
            ])
            ->add('attachmentName', TextType::class, [
                'label' => 'Nom du fichier joint',
                'required' => false,
                'attr' => [
                    'placeholder' => 'Ex : ordonnance, bilan, radio...',
                ],
            ])

            ->add('attachment', FileType::class, [
                'label' => 'Pièce jointe (PDF ou image)',
                'mapped' => true,
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Report::class,
        ]);
    }
}
