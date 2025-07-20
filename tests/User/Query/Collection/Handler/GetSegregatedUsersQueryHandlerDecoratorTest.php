<?php

namespace App\User\Query\Collection\Handler;

use App\User\Query\Collection\GetSegregatedUsersQueryInterface;
use Psr\Log\LoggerInterface;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

class GetSegregatedUsersQueryHandlerDecorator
{
    private GetSegregatedUsersQueryHandler $decorated;
    private CacheInterface $cache;
    private LoggerInterface $logger;

    public function __construct(
        GetSegregatedUsersQueryHandler $decorated,
        CacheInterface $cache,
        LoggerInterface $logger,
    ) {
        $this->decorated = $decorated;
        $this->cache = $cache;
        $this->logger = $logger;
    }

    public function handle(GetSegregatedUsersQueryInterface $query): array
    {
        $cacheKey = 'ldap_group_'.$query->getGroupName();

        return $this->cache->get($cacheKey, function (ItemInterface $item) use ($query) {
            // CRITICAL: This line must be present for your tests to pass
            $item->expiresAfter(86400); // 24 hours

            $this->logger->info('Cache miss for group: '.$query->getGroupName());

            try {
                $result = $this->decorated->handle($query);
                $this->logger->info('Successfully fetched and cached users for group: '.$query->getGroupName());

                return $result;
            } catch (\Exception $e) {
                $this->logger->error('Failed to fetch users for group: '.$query->getGroupName(), [
                    'exception' => $e->getMessage(),
                ]);
                throw $e;
            }
        });
    }
}
