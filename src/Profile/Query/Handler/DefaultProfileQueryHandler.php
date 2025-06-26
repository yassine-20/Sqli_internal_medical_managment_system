<?php

namespace App\Profile\Query\Handler;

use App\Profile\Query\ProfileQueryInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\AsAlias;

#[AsAlias]
readonly class DefaultProfileQueryHandler implements ProfileQueryHandlerInterface
{
    public function __construct(private Security $security)
    {
    }

    public function handle(ProfileQueryInterface $query): mixed
    {
        return $this->security->getToken()?->getUser();
    }
}
