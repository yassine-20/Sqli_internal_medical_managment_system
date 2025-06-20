<?php

declare(strict_types=1);

namespace App\DataFixtures\Trait;

use Symfony\Component\Ldap\Adapter\ExtLdap\EntryManager;
use Symfony\Component\Ldap\Entry;
use Symfony\Component\Ldap\Exception\LdapException;

trait RemoveTrait
{
    private function doReload(EntryManager $entryManager, string $sourcePath): void
    {
        $content = \file_get_contents($sourcePath);

        $entries = $this->decoder->decode($content, 'json');

        foreach ($entries as $item) {
            $dn = $item['dn'];
            try {
                $entryManager->remove(new Entry($dn));
            } catch (LdapException) {
                // ignore “not found” or permission errors
            }
        }

        foreach ($entries as $item) {
            try {
                $entryManager->add(new Entry($item['dn'], $item['attributes']));
            } catch (LdapException) {
            }
        }
    }
}
