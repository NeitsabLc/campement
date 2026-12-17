<?php

declare(strict_types=1);

namespace App\Tests\Unit\Service;

use App\Entity\Utilisateur;
use App\Service\NotificationChangementAdresse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\MailerInterface;

final class NotificationChangementAdresseTest extends TestCase
{
    /** @return iterable<string, array{\Throwable}> */
    public static function erreurs(): iterable
    {
        yield 'transport' => [new TransportException('Refus de ancienne@example.test')];
        yield 'autre erreur' => [new \RuntimeException('Échec pour ancienne@example.test')];
    }

    #[DataProvider('erreurs')]
    public function testUnEchecDEnvoiEstSignaleSansDonneePersonnelleAuJournal(\Throwable $erreur): void
    {
        $utilisateur = (new Utilisateur())->setPrenom('Camille')->setNom('Test')->setEmail('nouvelle@example.test');
        $mailer = $this->createStub(MailerInterface::class);
        $mailer->method('send')->willThrowException($erreur);
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects(self::once())->method('warning')->with(
            self::anything(),
            ['utilisateur_id' => (string) $utilisateur->getId(), 'type_erreur' => $erreur::class],
        );

        $notification = new NotificationChangementAdresse($mailer, $logger, 'expediteur@example.test', 'Campement');

        self::assertFalse($notification->envoyer($utilisateur, 'ancienne@example.test'));
    }
}
