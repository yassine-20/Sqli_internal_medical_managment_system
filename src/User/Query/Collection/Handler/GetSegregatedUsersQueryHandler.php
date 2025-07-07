<?php

namespace App\User\Query\Collection\Handler;

use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use App\User\Query\Collection\Handler\Base\GetSegregatedUsersQueryHandler as InnerHandler;
use Psr\Cache\InvalidArgumentException;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class GetSegregatedUsersQueryHandler
{
    public function __construct(
        private InnerHandler $innerHandler,
        private CacheInterface $ldapCache,
        private LoggerInterface $logger,
    ) {
    }

    /**
     * @throws InvalidArgumentException
     */
    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $groupName = $query->getGroupName();

        return $this->ldapCache->get('ldap_group_'.$groupName, function (ItemInterface $item) use ($groupName, $query) {
            $this->logger->info('Appel LDAP pour le groupe : '.$groupName);
            $item->expiresAfter(86400);

            return $this->innerHandler->handle($query);
        });
    }
}
