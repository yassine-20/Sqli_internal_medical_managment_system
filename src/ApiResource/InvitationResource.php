<?php

declare(strict_types=1);

namespace App\ApiResource;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Post;
use App\Api\State\Processor\PostInvitationProcessor;
use App\Entity\Invitation as InvitationEntity;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Validator\Constraints\Valid;

#[ApiResource(
    operations: [
        new Post(
            uriTemplate: '/new_invitation',
            formats: ['json' => ['application/json']],
            processor: PostInvitationProcessor::class,
        ),
    ],
)]
#[Map(target: InvitationEntity::class)]
class InvitationResource
{
    #[Map(target: 'collaborator')]
    public ?string $collaborator = null;

    #[Map(target: 'doctor')]
    public ?string $doctor = null;

    #[Map(if: false)]
    #[Valid]
    /** @var TimeSlotResource[] */
    public ?array $timeSlots = null;
}
