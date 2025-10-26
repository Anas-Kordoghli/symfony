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

    public function countEnabledEvents(): int
    {
  
        return (int) $this->createQueryBuilder('e') 
            ->select('COUNT(e.id)')             
            ->where('e.enable = :status')       
            ->setParameter('status', true)     
            ->getQuery()
            ->getSingleScalarResult();        
    }
}