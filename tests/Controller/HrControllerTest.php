<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HrControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = static::createClient();
        $response = $client->request('GET', '/hr');
        dd($client->getResponse()->getStatusCode(), $client->getResponse()->getContent());
    }
}
