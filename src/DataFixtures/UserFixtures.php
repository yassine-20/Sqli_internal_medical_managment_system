<?php
namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Bundle\FixturesBundle\FixtureGroupInterface;
use Symfony\Component\Ldap\LdapInterface;
use Symfony\Component\Ldap\Entry;
use Doctrine\Persistence\ObjectManager;

class UserFixtures extends Fixture implements DependentFixtureInterface, FixtureGroupInterface
{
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

        // Ensure 'ou=users' exists
        $ouUsersDn = 'ou=users,' . $this->baseDn;
        $ouUsersEntry = new Entry($ouUsersDn, [
            'objectClass' => ['top', 'organizationalUnit'],
            'ou'          => ['users'],
        ]);
        try {
            $entryManager->add($ouUsersEntry);
        } catch (\Throwable) {
            // already exists
        }

        // Load users data from JSON
        $projectDir = dirname(__DIR__, 2);
        $jsonPath = $projectDir . '/fixtures/ldap/users.json';
        $data = json_decode((string) file_get_contents($jsonPath), true);
        $users = $data['users'] ?? [];

        foreach ($users as $u) {
            $dn = sprintf('cn=%s,%s', $u['cn'], $ouUsersDn);
            try {
                $entryManager->remove(new Entry($dn), true);
            } catch (\Throwable) {
                // ignore
            }

            $entryManager->add(new Entry($dn, [
                'objectClass'   => ['top', 'inetOrgPerson'],
                'uid'           => [$u['uid']],
                'cn'            => [$u['cn']],
                'sn'            => [$u['sn']],
                'userPassword'  => [$u['userPassword'] ?? '123456'],
                'mail'          => [$u['mail']],
                'displayName'   => [$u['displayName']],
            ]));
        }
    }

    public function getDependencies(): array
    {
        return [RoleFixtures::class];
    }

    public static function getGroups(): array
    {
        return ['ldap'];
    }
}