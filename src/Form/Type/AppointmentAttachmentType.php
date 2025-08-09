<?php

namespace App\Form\Type;

use App\DTO\AppointmentWithAttachment;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\FileType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\File;
use Symfony\Component\Validator\Constraints\NotBlank;

class AppointmentAttachmentType extends AbstractType
{
    public function __construct(
        #[Autowire(param: 'app.files.allowed_mimetypes')]
        private array $allowedFileTypeMimes,
        #[Autowire(param: 'app.files.allowed_file_size')]
        private string $maxAllowedFileSize,
    ) {
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Nom de la pièce jointe',
                'required' => true,
                'constraints' => [
                    new NotBlank(['message' => 'Veuillez saisir un libellé pour la pièce jointe.']),
                ],
            ])
            ->add('file', FileType::class, [
                'label' => 'Fichier à joindre',
                'required' => true,
                'constraints' => [
                    new File([
                        'maxSize' => $this->maxAllowedFileSize,
                        'mimeTypes' => $this->allowedFileTypeMimes,
                        'mimeTypesMessage' => 'Seuls les fichiers PDF, DOCX ou images (JPEG, PNG) sont autorisés.',
                    ]),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => AppointmentWithAttachment::class,
        ]);
    }
}
