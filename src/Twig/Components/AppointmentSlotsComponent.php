<?php

namespace App\Twig\Components;

use App\DTO\Appointment;
use App\Form\Type\AppointmentType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormInterface;
use Symfony\UX\LiveComponent\Attribute\AsLiveComponent;
use Symfony\UX\LiveComponent\Attribute\LiveProp;
use Symfony\UX\LiveComponent\DefaultActionTrait;
use Symfony\UX\LiveComponent\LiveCollectionTrait;

#[AsLiveComponent]
class AppointmentSlotsComponent extends AbstractController
{
    use DefaultActionTrait;
    use LiveCollectionTrait;

    #[LiveProp(fieldName: 'formData')]
    public ?Appointment $appointment = null;

    public function mount(?Appointment $formData = null): void
    {
        $this->appointment = $formData;
    }

    protected function instantiateForm(): FormInterface
    {
        return $this->createForm(
            AppointmentType::class,
            $this->appointment,
            ['validation_groups' => ['Default', 'slots']]
        );
    }
}
