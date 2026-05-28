<?php

namespace App\Repository;

use App\Entity\Event;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class EventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Event::class);
    }

    public function findByMatchId(int $matchId): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.match = :matchId')
            ->setParameter('matchId', $matchId)
            ->orderBy('e.minute', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function findByTeamId(int $teamId): array
    {
        return $this->createQueryBuilder('e')
            ->andWhere('e.team = :teamId')
            ->setParameter('teamId', $teamId)
            ->orderBy('e.minute', 'ASC')
            ->getQuery()
            ->getResult();
    }
}
