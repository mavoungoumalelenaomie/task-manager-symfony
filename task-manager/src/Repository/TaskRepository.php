<?php

namespace App\Repository;

use App\Entity\Task;
use App\Entity\User; // ⚠️ Import de la classe User
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Task>
 */
class TaskRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Task::class);
    }

    /**
     * Retourne toutes les tâches d’un utilisateur donné,
     * triées par date de création décroissante.
     *
     * @param User $user
     * @return Task[]
     */
    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('t')
            ->andWhere('t.assignedUser = :user') // ⚠️ utilise bien le champ défini dans Task (assignedUser)
            ->setParameter('user', $user)
            ->orderBy('t.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
