<?php

namespace App\Repository;

use App\Entity\Mecz;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class MatchRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Mecz::class);
    }

    public function findAllOrderedByDate(): array
    {
        return $this->createQueryBuilder('m')
            ->orderBy('m.matchDate', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function findByTeamId(int $teamId): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.homeTeam', 'h')
            ->leftJoin('m.awayTeam', 'a')
            ->andWhere('h.id = :id OR a.id = :id')
            ->setParameter('id', $teamId)
            ->orderBy('m.matchDate', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
