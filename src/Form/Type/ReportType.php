<?php

namespace App\Form\Type;

use App\DTO\Report;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Form\Extension\Core\Type\TextType;

class ReportType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('content', TextareaType::class, [
                'label' => 'Rapport médical',
                'required' => false,
                'attr' => ['class' => 'ckeditor'], 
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
                'constraints' => [
                    new File([
                        'maxSize' => '2M',
                        'mimeTypes' => [
                            'application/pdf',
                            'image/*',
                        ],
                        'mimeTypesMessage' => 'Veuillez télécharger un fichier PDF ou une image valide',
                    ])
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Report::class,
        ]);
    }
}
