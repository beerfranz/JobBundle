<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Repository;

use Beerfranz\JobBundle\Entity\Job;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Job>
 */
class JobRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Job::class);
    }

    public function getQueryBuilder(array $criteria = [], array $orderBy = [], ?int $limit = null, ?int $offset = null): QueryBuilder
    {
    	$q = $this->createQueryBuilder('j')
            ->setMaxResults($limit)
            ->setFirstResult($offset)
        ;

        foreach($criteria as $key => $opts)
        {
            if ($key === 'status') {
                $q->andWhere('j.status = :status')
                  ->setParameter('status', $opts);
            }
            if ($key === 'statuses') {
                $q->andWhere('j.status in :statuses')
                  ->setParameter('statuses', $opts);
            }
            if ($key === 'userId') {
            	$q->andWhere('j.createdBy = :userId')
            	  ->setParameter('userId', $opts);
            }
        }

        foreach($orderBy as $key => $sens)
        {
            if ($key === "null")
                continue;
            $q->addOrderBy('j.' . $key, $sens);
        }

        return $q;
    }

    public function getCollection(array $criteria = [], array $orderBy = [], int $limit = 20, int $offset = 0): Paginator
    {
        $q = $this->getQueryBuilder($criteria, $orderBy, $limit, $offset);

        $query = $q->getQuery();

        return new Paginator($query, $fetchJoinCollection = false);
   }
}
