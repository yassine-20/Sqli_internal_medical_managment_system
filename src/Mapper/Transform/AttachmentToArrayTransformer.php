<?php

declare(strict_types=1);

namespace App\Mapper\Transform;

use App\DTO\Attachment;
use App\Entity\Appointment as AppointmentEntity;
use App\Entity\AppointmentAttachment;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\ObjectMapper\TransformCallableInterface;

class AttachmentToArrayTransformer implements TransformCallableInterface
{
    public function __construct(private ObjectMapperInterface $mapper)
    {
    }

    public function __invoke(mixed $value, object $source, ?object $target): mixed
    {
        if (!$source instanceof AppointmentEntity) {
            return [];
        }

        $attachments = $source->getAttachments();

        $output = [];

        /** @var AppointmentAttachment $attachment */
        foreach ($attachments as $attachment) {
            $output[] = $this->mapper->map($attachment, Attachment::class);
        }

        return $output;
    }
}
