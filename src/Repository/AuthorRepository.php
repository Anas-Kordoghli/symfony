<?php

namespace App\Repository;

use App\Entity\Author;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;


class AuthorRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Author::class);
    }


    public function searchByBookCount(?int $min, ?int $max)
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.books', 'b')
            ->groupBy('a.id');

        $conditions = [];
        if ($min !== null) {
            $conditions[] = 'COUNT(b) >= :min';
            $qb->setParameter('min', $min);
        }
        if ($max !== null) {
            $conditions[] = 'COUNT(b) <= :max';
            $qb->setParameter('max', $max);
        }

        if ($conditions) {
            $qb->having(implode(' AND ', $conditions));
        }

        return $qb->getQuery()->getResult();
    }

    public function deleteAuthorsWithNoBooks(): int
    {
        $qb = $this->createQueryBuilder('a')
            ->leftJoin('a.books', 'b')
            ->groupBy('a.id')
            ->having('COUNT(b) = 0');

         $authors = $qb->getQuery()->getResult();

        $deleted = 0;
        foreach ($authors as $author) {
            $this->getEntityManager()->remove($author);
            $deleted++;
        }
        $this->getEntityManager()->flush();

        return $deleted;
    }
}
