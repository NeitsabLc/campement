<?php

declare(strict_types=1);

namespace App\Tests\Functional\Utilisateur;

use App\Entity\Groupe;
use App\Entity\Sejour;
use App\Entity\Utilisateur;
use App\Repository\GroupeRepository;
use App\Repository\SejourRepository;
use App\Repository\UtilisateurRepository;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Crawler;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\MailerInterface;

final class ModificationIdentiteTest extends WebTestCase
{
    private KernelBrowser $client;
    private Sejour $sejour;
    private Sejour $autreSejour;

    /** @var list<string> */
    private array $utilisateursCrees = [];

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $sejour = static::getContainer()->get(SejourRepository::class)->findOneBy(['nom' => 'Séjour de développement']);
        self::assertInstanceOf(Sejour::class, $sejour);
        $this->sejour = $sejour;
        $this->autreSejour = new Sejour(
            'Autre séjour '.bin2hex(random_bytes(4)),
            new \DateTimeImmutable('2028-08-01'),
            new \DateTimeImmutable('2028-08-10'),
        );
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $entityManager->persist($this->autreSejour);
        $entityManager->flush();
    }

    protected function tearDown(): void
    {
        $connexion = static::getContainer()->get(Connection::class);
        foreach ($this->utilisateursCrees as $id) {
            $connexion->executeStatement('DELETE FROM campement.utilisateur WHERE id = :id', ['id' => $id]);
        }
        $connexion->executeStatement('DELETE FROM campement.sejour WHERE id = :id', ['id' => (string) $this->autreSejour->getId()]);
        parent::tearDown();
    }

    /** @return iterable<string, array{string, string}> */
    public static function champsDIdentite(): iterable
    {
        yield 'prénom' => ['prenom', 'Dominique'];
        yield 'nom' => ['nom', 'Autre nom'];
        yield 'adresse électronique' => ['email', 'nouvelle-adresse@example.test'];
    }

    #[DataProvider('champsDIdentite')]
    public function testUnGestionnaireNeModifiePasLIdentiteDUnGestionnaireMultiSejours(string $champ, string $valeur): void
    {
        $cible = $this->creerGestionnaire($this->sejour, $this->autreSejour);
        $avant = $this->identite($cible);
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $this->soumettre($cible, [$champ => $valeur]);

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('[role="alert"]', 'ne peuvent être modifiés que par un administrateur');
        self::assertInputValueSame($champ, (string) $avant[$champ]);
        self::assertSame($avant, $this->identite($cible));
        self::assertEmailCount(0);
    }

    public function testLaRegleSAppliqueAuCompteDesigneParLeFormulaire(): void
    {
        $cible = $this->creerGestionnaire($this->sejour, $this->autreSejour);
        $avant = $this->identite($cible);
        $gestionnaire = $this->compte('gestionnaire@campement.local');
        $this->client->loginUser($gestionnaire);

        $this->soumettre($gestionnaire, ['utilisateur_id' => (string) $cible->getId(), 'email' => $this->adresse()]);

        self::assertResponseStatusCodeSame(422);
        self::assertSame($avant, $this->identite($cible));
    }

    public function testUnEchecDeNotificationConserveLaModification(): void
    {
        $cible = $this->creerGestionnaire($this->sejour);
        $nouvelleAdresse = $this->adresse();
        $mailer = $this->createStub(MailerInterface::class);
        $mailer->method('send')->willThrowException(new TransportException('Serveur indisponible'));
        $this->client->disableReboot();
        static::getContainer()->set(MailerInterface::class, $mailer);
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $this->soumettre($cible, ['email' => $nouvelleAdresse]);

        self::assertResponseRedirects();
        self::assertSame($nouvelleAdresse, $this->identite($cible)['email']);
        $this->client->followRedirect();
        self::assertSelectorTextContains('[role="alert"]', 'n’a pas pu être prévenue');
    }

    public function testLesChampsDIdentiteNonModifiablesSontEnLectureSeule(): void
    {
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $crawler = $this->ouvrir($this->creerGestionnaire($this->sejour, $this->autreSejour));
        self::assertCount(3, $crawler->filter('#user-form input[readonly]'));
        self::assertSelectorTextContains('#identite-non-modifiable', 'administrateur');

        $crawler = $this->ouvrir($this->creerGestionnaire($this->sejour));
        self::assertCount(0, $crawler->filter('#user-form input[readonly]'));
    }

    public function testUnGestionnaireModifieLAdresseDUnGestionnaireDeSonSeulSejour(): void
    {
        $cible = $this->creerGestionnaire($this->sejour);
        $ancienneAdresse = $cible->getEmail();
        $nouvelleAdresse = $this->adresse();
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $this->soumettre($cible, ['email' => $nouvelleAdresse]);

        $this->assertModificationEtNotification($cible, $ancienneAdresse, $nouvelleAdresse);
    }

    public function testUnGestionnaireModifieLAdresseDUnCompteDUniteDeSonSejour(): void
    {
        $groupe = static::getContainer()->get(GroupeRepository::class)->findPourSejour($this->sejour)[0] ?? null;
        self::assertInstanceOf(Groupe::class, $groupe);
        $cible = $this->enregistrer($this->nouveauCompte(Utilisateur::ROLE_GROUPE)->setGroupe($groupe));
        $ancienneAdresse = $cible->getEmail();
        $nouvelleAdresse = $this->adresse();
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $this->soumettre($cible, ['email' => $nouvelleAdresse]);

        $this->assertModificationEtNotification($cible, $ancienneAdresse, $nouvelleAdresse);
    }

    public function testUnGestionnaireMultiSejoursModifieSaPropreIdentite(): void
    {
        $cible = $this->creerGestionnaire($this->sejour, $this->autreSejour);
        $this->client->loginUser($cible);

        $this->soumettre($cible, ['nom' => 'Nom corrigé']);

        self::assertResponseRedirects();
        self::assertSame('Nom corrigé', $this->identite($cible)['nom']);
        self::assertEmailCount(0);
    }

    public function testUnAdministrateurModifieLAdresseDUnGestionnaireMultiSejours(): void
    {
        $cible = $this->creerGestionnaire($this->sejour, $this->autreSejour);
        $ancienneAdresse = $cible->getEmail();
        $nouvelleAdresse = $this->adresse();
        $this->client->loginUser($this->compte('admin@campement.local'));

        $this->soumettre($cible, [
            'email' => $nouvelleAdresse,
            'sejours' => [(string) $this->sejour->getId(), (string) $this->autreSejour->getId()],
        ]);

        $this->assertModificationEtNotification($cible, $ancienneAdresse, $nouvelleAdresse);
    }

    public function testUnGestionnaireNAccedePasAuCompteDUnAutreSejour(): void
    {
        $cible = $this->creerGestionnaire($this->autreSejour);
        $this->client->loginUser($this->compte('gestionnaire@campement.local'));

        $this->client->request('GET', '/utilisateurs/'.$cible->getId().'/modifier?sejour='.$this->sejour->getId());

        self::assertResponseStatusCodeSame(404);
    }

    private function assertModificationEtNotification(Utilisateur $cible, string $ancienneAdresse, string $nouvelleAdresse): void
    {
        self::assertResponseRedirects();
        self::assertEmailCount(1);
        $message = self::getMailerMessage();
        self::assertInstanceOf(TemplatedEmail::class, $message);
        self::assertEmailAddressContains($message, 'To', $ancienneAdresse);
        self::assertEmailHtmlBodyContains($message, 'adresse de connexion');
        self::assertEmailHtmlBodyNotContains($message, $nouvelleAdresse);
        self::assertSame($nouvelleAdresse, $this->identite($cible)['email']);
    }

    private function ouvrir(Utilisateur $cible): Crawler
    {
        $crawler = $this->client->request('GET', '/utilisateurs/'.$cible->getId().'/modifier?sejour='.$this->sejour->getId());
        self::assertResponseIsSuccessful();

        return $crawler;
    }

    /** @param array<string, string|list<string>> $valeurs */
    private function soumettre(Utilisateur $cible, array $valeurs): void
    {
        $formulaire = $this->ouvrir($cible)->selectButton('Enregistrer l’utilisateur')->form();
        // Les valeurs sont transmises telles quelles, y compris pour un champ en lecture seule.
        $this->client->request('POST', $formulaire->getUri(), array_replace($formulaire->getPhpValues(), $valeurs));
    }

    private function creerGestionnaire(Sejour ...$sejours): Utilisateur
    {
        $utilisateur = $this->nouveauCompte(Utilisateur::ROLE_GESTIONNAIRE);
        foreach ($sejours as $sejour) {
            $utilisateur->addSejourGere($sejour);
        }

        return $this->enregistrer($utilisateur);
    }

    private function nouveauCompte(string $role): Utilisateur
    {
        return (new Utilisateur())
            ->setPrenom('Camille')
            ->setNom('Identité')
            ->setEmail($this->adresse())
            ->setPassword('mot-de-passe-inutilisable')
            ->setRole($role);
    }

    private function enregistrer(Utilisateur $utilisateur): Utilisateur
    {
        $entityManager = static::getContainer()->get(EntityManagerInterface::class);
        $entityManager->persist($utilisateur);
        $entityManager->flush();
        $this->utilisateursCrees[] = (string) $utilisateur->getId();

        return $utilisateur;
    }

    private function adresse(): string
    {
        return 'identite-'.bin2hex(random_bytes(6)).'@example.test';
    }

    private function compte(string $email): Utilisateur
    {
        $utilisateur = static::getContainer()->get(UtilisateurRepository::class)->findOneBy(['email' => $email]);
        self::assertInstanceOf(Utilisateur::class, $utilisateur);

        return $utilisateur;
    }

    /** @return array<string, mixed> */
    private function identite(Utilisateur $utilisateur): array
    {
        $identite = static::getContainer()->get(Connection::class)->fetchAssociative(
            'SELECT prenom, nom, email FROM campement.utilisateur WHERE id = :id',
            ['id' => (string) $utilisateur->getId()],
        );
        self::assertIsArray($identite);

        return $identite;
    }
}
