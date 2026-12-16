<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Utilisateur;
use Psr\Log\LoggerInterface;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

final class NotificationChangementAdresse
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly LoggerInterface $logger,
        #[Autowire('%env(MAILER_FROM_EMAIL)%')] private readonly string $emailExpediteur,
        #[Autowire('%env(MAILER_FROM_NAME)%')] private readonly string $nomExpediteur,
    ) {
    }

    /** Prévient l'ancienne adresse ; un échec d'envoi ne remet pas en cause la modification. */
    public function envoyer(Utilisateur $utilisateur, string $ancienneAdresse): bool
    {
        try {
            $this->mailer->send((new TemplatedEmail())
                ->from(new Address($this->emailExpediteur, $this->nomExpediteur))
                ->to($ancienneAdresse)
                ->subject('Votre adresse de connexion à Campement a été modifiée')
                ->htmlTemplate('emails/changement_adresse.html.twig')
                ->context(['utilisateur' => $utilisateur]));
        } catch (\Throwable $exception) {
            // Le message de l'erreur peut contenir l'adresse : seul son type est journalisé.
            $this->logger->warning('Notification de changement d’adresse non envoyée.', [
                'utilisateur_id' => (string) $utilisateur->getId(),
                'type_erreur' => $exception::class,
            ]);

            return false;
        }

        return true;
    }
}
