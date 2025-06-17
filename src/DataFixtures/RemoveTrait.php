<?php

declare(strict_types=1);

namespace App\DataFixtures;

use Symfony\Component\Ldap\Entry;

trait RemoveTrait
{
    private function removeBaseEntry(string $entry): void
    {
        $manager = $this->ldap->getEntryManager();
        $manager->remove(new Entry( $entry));
    }

    private function removeChildEntries(string $baseDn, string $query): void
    {
        $manager = $this->ldap->getEntryManager();

        $query = $this->ldap->query($baseDn, $query);
        $results = $query->execute();

        /** @var Entry $result */
        foreach ($results as $result) {
            $manager->remove($result);
        }
    }
}
