<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class AppointmentConfirmationTest extends WebTestCase
{
    public function testConfirmPageLoadsWithValidSignedUrl(): void
    {
        $client = static::createClient();

        $signedUrl = '/appointments/confirm/8?_expiration=1752009245&_hash=cGasQ7Kr4zKa4M3xz_BVfo7qHG3xLhgaipx48l4yWTk';

        $client->request('GET', $signedUrl);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1:contains("Confirmation de Rendez-vous Médical")');
    }

    public function testConfirmPageFailsWithInvalidSignature(): void
    {
        $client = static::createClient();

        $client->request('GET', '/appointments/confirm/8?_expiration=0&_hash=invalidhash');

        $this->assertResponseStatusCodeSame(403);
    }

    public function testConfirmSubmitConfirmsAppointment(): void
    {
        $client = static::createClient();

        $signedUrl = '/appointments/confirm/8?_expiration=1752009245&_hash=cGasQ7Kr4zKa4M3xz_BVfo7qHG3xLhgaipx48l4yWTk';
        $crawler = $client->request('GET', $signedUrl);

        $form = $crawler->selectButton('Confirmer ma présence')->form();

        $client->submit($form, [
            '_token' => $form->get('_token')->getValue(),
            'action' => 'confirm',
        ]);

        $this->assertResponseRedirects();

        $client->followRedirect();

        $this->assertSelectorExists('.alert-success');
        $this->assertSelectorTextContains('.alert-success', 'Votre présence a été confirmée.');
    }

    public function testConfirmSubmitDeclinesAppointment(): void
    {
        $client = static::createClient();

        $signedUrl = '/appointments/confirm/8?_expiration=1752009245&_hash=cGasQ7Kr4zKa4M3xz_BVfo7qHG3xLhgaipx48l4yWTk';
        $crawler = $client->request('GET', $signedUrl);

        $form = $crawler->selectButton('Décliner')->form();

        $client->submit($form, [
            '_token' => $form->get('_token')->getValue(),
            'action' => 'decline',
        ]);

        $this->assertResponseRedirects();

        $client->followRedirect();

        $this->assertSelectorExists('.alert-info');
        $this->assertSelectorTextContains('.alert-info', 'Vous avez décliné le rendez-vous.');
    }
}
