<?php

namespace App\Command;

use App\Entity\Project;
use App\Entity\Task;
use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

#[AsCommand(
    name: 'app:create-demo-user',
    description: 'Crée un utilisateur de démo avec des projets et tâches exemples.',
)]
class CreateDemoUserCommand extends Command
{
    public function __construct(
        private EntityManagerInterface $em,
        private UserPasswordHasherInterface $hasher,
        private UserRepository $userRepo,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        $email = 'admin@taskmaster.fr';

        // Vérifie si l'utilisateur existe déjà
        $existing = $this->userRepo->findOneBy(['email' => $email]);
        if ($existing) {
            $io->warning("L'utilisateur {$email} existe déjà. Aucune action effectuée.");
            return Command::SUCCESS;
        }

        // Crée l'utilisateur
        $user = new User();
        $user->setEmail($email);
        $user->setRoles(['ROLE_USER']);
        $user->setPassword($this->hasher->hashPassword($user, 'password'));
        $this->em->persist($user);

        // Projet 1
        $project1 = new Project();
        $project1->setName('Application Web');
        $project1->setDescription('Développement du gestionnaire de tâches Symfony.');
        $project1->setCreatedAt(new \DateTime('-10 days'));
        $project1->setUser($user);
        $this->em->persist($project1);

        // Projet 2
        $project2 = new Project();
        $project2->setName('API REST');
        $project2->setDescription('Mise en place de l\'API Platform pour les tâches et projets.');
        $project2->setCreatedAt(new \DateTime('-5 days'));
        $project2->setUser($user);
        $this->em->persist($project2);

        // Tâches
        $tasks = [
            ['Initialiser le projet Symfony', 'Installer Symfony 7.4 et configurer l\'environnement de développement.', 'terminee', 'Application Web', '-10 days'],
            ['Créer les entités Doctrine', 'User, Task, Project et Category avec leurs relations.', 'terminee', 'Application Web', '-9 days'],
            ['Configurer la sécurité', 'Authentification par formulaire, CSRF, remember_me.', 'terminee', 'Application Web', '-8 days'],
            ['Créer les contrôleurs', 'TaskController, ProjectController, DashboardController.', 'en_cours', 'Application Web', '-6 days'],
            ['Créer les templates Twig', 'Base.html.twig, dashboard, tâches, projets.', 'en_cours', 'Application Web', '-5 days'],
            ['Configurer API Platform', 'Exposer les entités via des routes API REST.', 'en_cours', 'API REST', '-4 days'],
            ['Rédiger la documentation', 'README, documentation de l\'API, guide utilisateur.', 'a_faire', 'Application Web', '-2 days'],
            ['Tests unitaires', 'Couvrir les contrôleurs et services avec PHPUnit.', 'a_faire', 'Application Web', '-1 days'],
            ['Déploiement en production', 'Configurer le serveur, les variables d\'environnement et déployer.', 'a_faire', 'API REST', 'now'],
        ];

        foreach ($tasks as [$title, $desc, $statut, $project, $date]) {
            $task = new Task();
            $task->setTitle($title);
            $task->setDescription($desc);
            $task->setStatut($statut);
            $task->setProject($project);
            $task->setCreatedAt(new \DateTime($date));
            $task->setAssignedUser($user);
            $this->em->persist($task);
        }

        $this->em->flush();

        $io->success([
            "Utilisateur de démo créé avec succès !",
            "Email    : {$email}",
            "Mot de passe : password",
            "2 projets et " . count($tasks) . " tâches créés.",
        ]);

        return Command::SUCCESS;
    }
}
