<?php
namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Symfony\Component\Ldap\LdapInterface;
use Symfony\Component\Ldap\Entry;
use Doctrine\Persistence\ObjectManager;

class RoleFixtures extends Fixture implements FixtureGroupInterface
{
    protected static string $defaultName = 'app:load-ldap-fixtures';

    private LdapInterface $ldap;
    private string $baseDn = 'dc=ldaplocal,dc=com';

    public function __construct(LdapInterface $ldap)
    {
        $this->ldap = $ldap;
    }

    public function load(ObjectManager $manager): void
    {
        // Bind as LDAP admin
        $this->ldap->bind(
            'cn=admin,' . $this->baseDn,
            $_ENV['LDAP_ADMIN_PASSWORD']
        );

        $entryManager = $this->ldap->getEntryManager();

        // Ensure 'ou=groups' exists
        $ouGroupsDn = 'ou=groups,' . $this->baseDn;
        $ouGroupsEntry = new Entry($ouGroupsDn, [
            'objectClass' => ['top', 'organizationalUnit'],
            'ou'          => ['groups'],
        ]);
        try {
            $entryManager->add($ouGroupsEntry);
        } catch (\Throwable) {
            // already exists
        }

        // Load roles data from JSON
        $projectDir = dirname(__DIR__, 2);
        $jsonPath = $projectDir . '/fixtures/ldap/roles.json';
        $data = json_decode((string) file_get_contents($jsonPath), true);
        $roles = $data['roles'] ?? [];

        foreach ($roles as $role) {
            $group = $role['group'];
            $members = $role['members'];
            $dn = sprintf('cn=%s,%s', $group, $ouGroupsDn);

            // Remove old entry if exists
            try {
                $entryManager->remove(new Entry($dn), true);
            } catch (\Throwable) {
                // ignore
            }

            // Add new entry
            $entryManager->add(new Entry($dn, [
                'objectClass' => ['top', 'groupOfNames'],
                'cn'          => [$group],
                'member'      => $members,
            ]));
        }
    }

    public static function getGroups(): array
    {
        return ['ldap'];
    }
}