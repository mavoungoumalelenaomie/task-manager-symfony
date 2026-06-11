<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Project;
use App\Entity\Task;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Utilisateur de démonstration 1
        $user1 = new User();
        $user1->setEmail('demo@example.com');
        $user1->setRoles(['ROLE_USER']);
        $user1->setPassword($this->passwordHasher->hashPassword($user1, 'demo123'));
        $manager->persist($user1);

        // Utilisateur de démonstration 2
        $user2 = new User();
        $user2->setEmail('user@example.com');
        $user2->setRoles(['ROLE_USER']);
        $user2->setPassword($this->passwordHasher->hashPassword($user2, 'password123'));
        $manager->persist($user2);

        // Utilisateur administrateur
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setRoles(['ROLE_ADMIN', 'ROLE_USER']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Projets de démonstration pour user1
        $project1 = new Project();
        $project1->setName('Gestion des tâches');
        $project1->setDescription('Application web pour gérer les tâches personnelles');
        $project1->setCreatedAt(new \DateTime('2026-06-10'));
        $project1->setUser($user1);
        $manager->persist($project1);

        $project2 = new Project();
        $project2->setName('Site E-commerce');
        $project2->setDescription('Plateforme de vente en ligne');
        $project2->setCreatedAt(new \DateTime('2026-06-09'));
        $project2->setUser($user1);
        $manager->persist($project2);

        // Tâches pour user1
        $task1 = new Task();
        $task1->setTitle('Configurer la base de données');
        $task1->setDescription('Mettre en place PostgreSQL et les migrations');
        $task1->setStatut('terminee');
        $task1->setProject('Gestion des tâches');
        $task1->setCreatedAt(new \DateTime('2026-06-08'));
        $task1->setAssignedUser($user1);
        $manager->persist($task1);

        $task2 = new Task();
        $task2->setTitle('Créer les entités Symfony');
        $task2->setDescription('User, Task, Project, Category');
        $task2->setStatut('en_cours');
        $task2->setProject('Gestion des tâches');
        $task2->setCreatedAt(new \DateTime('2026-06-09'));
        $task2->setAssignedUser($user1);
        $manager->persist($task2);

        $task3 = new Task();
        $task3->setTitle('Implémenter l\'authentification');
        $task3->setDescription('Système de connexion avec formulaire');
        $task3->setStatut('a_faire');
        $task3->setProject('Gestion des tâches');
        $task3->setCreatedAt(new \DateTime('2026-06-10'));
        $task3->setAssignedUser($user1);
        $manager->persist($task3);

        $task4 = new Task();
        $task4->setTitle('Concevoir le panier');
        $task4->setDescription('Ajouter, supprimer, modifier les articles');
        $task4->setStatut('a_faire');
        $task4->setProject('Site E-commerce');
        $task4->setCreatedAt(new \DateTime('2026-06-10'));
        $task4->setAssignedUser($user1);
        $manager->persist($task4);

        // Projets pour user2
        $project3 = new Project();
        $project3->setName('Application Mobile');
        $project3->setDescription('Développement d\'une app mobile');
        $project3->setCreatedAt(new \DateTime('2026-06-10'));
        $project3->setUser($user2);
        $manager->persist($project3);

        // Tâches pour user2
        $task5 = new Task();
        $task5->setTitle('Installer Flutter');
        $task5->setDescription('Configuration de l\'environnement');
        $task5->setStatut('terminee');
        $task5->setProject('Application Mobile');
        $task5->setCreatedAt(new \DateTime('2026-06-05'));
        $task5->setAssignedUser($user2);
        $manager->persist($task5);

        $task6 = new Task();
        $task6->setTitle('Créer l\'interface de login');
        $task6->setDescription('Design et implémentation');
        $task6->setStatut('en_cours');
        $task6->setProject('Application Mobile');
        $task6->setCreatedAt(new \DateTime('2026-06-10'));
        $task6->setAssignedUser($user2);
        $manager->persist($task6);

        $manager->flush();
    }
}
