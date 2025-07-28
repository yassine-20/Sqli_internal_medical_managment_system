<?php

declare(strict_types=1);

namespace App\Api\State\Processor;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\ApiResource\InvitationResource;
use App\ApiResource\TimeSlotResource;
use App\Entity\Invitation as InvitationEntity;
use App\Entity\TimeSlot as TimeSlotEntity;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;
use Symfony\Component\ObjectMapper\ObjectMapperInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

class PostInvitationProcessor implements ProcessorInterface
{
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private ObjectMapperInterface $objectMapper,
        private ValidatorInterface $validator,
        private SerializerInterface $serializer,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = [])
    {
        if (!$data instanceof InvitationResource) {
            return null;
        }

        $timesSlots = $data->timeSlots;

        $entity = new InvitationEntity();
        $this->objectMapper->map($data, $entity);

        /** @var TimeSlotResource $timeSlot */
        foreach ($timesSlots as $timeSlot) {
            $item = new TimeSlotEntity();
            $this->objectMapper->map($timeSlot, $item);
            $item->setInvitation($entity);
            $entity->addTimeSlot($item);
        }

        $errors = $this->validator->validate($entity);

        if ($errors->count() > 0) {
            return throw new UnprocessableEntityHttpException($errors->get(0)->getMessage());
        }

        return $this->persistProcessor->process($entity, $operation, $uriVariables, $context);
    }
}
