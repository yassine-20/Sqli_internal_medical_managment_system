<?php

declare(strict_types=1);

namespace App\Form\Type;

use App\DTO\BaseInvitation as BaseInvitationDTO;
use App\Entity\Invitation;
use App\Enum\VisitType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CollectionType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class InvitationType extends AbstractType
{
    public function getParent(): string
    {
        return BaseCommonType::class;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('visitType', EnumType::class, [
            'class' => VisitType::class,
            'placeholder' => 'Sélectionner un type de visite',
        ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => BaseInvitationDTO::class,
            'allow_extra_fields' => true,
            'csrf_protection' => true,
            'csrf_field_name' => '_token',
            'csrf_token_id' => '_filter_events_token',
        ]);
    }
}
