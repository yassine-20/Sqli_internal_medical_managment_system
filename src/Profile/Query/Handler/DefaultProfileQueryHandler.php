<?php

namespace App\Profile\Query\Handler;

use App\Profile\Query\ProfileQueryInterface;
use App\Service\UserDataProvider;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
readonly class DefaultProfileQueryHandler implements ProfileQueryHandlerInterface
{
    public function __construct(private UserDataProvider $userProvider)
    {
    }

    public function handle(ProfileQueryInterface $query): mixed
    {
        return $this->userProvider->getUserByIdentifier($query->getUserIdentifier());
    }
}
