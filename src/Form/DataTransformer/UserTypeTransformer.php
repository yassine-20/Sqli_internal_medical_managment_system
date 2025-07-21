<?php

declare(strict_types=1);

namespace App\Form\DataTransformer;

use App\DTO\User as UserDTO;
use App\Profile\Query\GetUserProfileQuery;
use App\Profile\Query\Handler\GetUserFromLdapQueryHandler;
use App\Profile\Query\Handler\ProfileQueryHandlerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Form\DataTransformerInterface;

class UserTypeTransformer implements DataTransformerInterface
{
    public function __construct(
        #[Autowire(service: GetUserFromLdapQueryHandler::class)]
        private ProfileQueryHandlerInterface $userQuery,
    ) {
    }

    /**
     * Transforms the Common Name into a UserDTO object.
     *
     * @param string $value
     *
     * @return UserDTO
     */
    public function transform(mixed $value): mixed
    {
        if (null === $value) {
            return null;
        }

        $userQuery = new GetUserProfileQuery($value);

        return $this->userQuery->handle($userQuery);
    }

    /**
     * Transforms a User object to Common Name represenation.
     *
     * @param UserDTO $value
     *
     * @return string
     */
    public function reverseTransform(mixed $value): mixed
    {
        if (!$value instanceof UserDTO) {
            return null;
        }

        return $value->cn;
    }
}
