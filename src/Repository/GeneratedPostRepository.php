<?php

namespace App\Repository;

use App\Entity\BusinessProfile;
use App\Entity\GeneratedPost;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class GeneratedPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, GeneratedPost::class);
    }

    /**
     * @return GeneratedPost[]
     */
    public function findByProfile(BusinessProfile $profile, ?string $platform = null, int $page = 1, int $limit = 10): array
    {
        $qb = $this->createQueryBuilder('p')
            ->where('p.businessProfile = :profile')
            ->setParameter('profile', $profile)
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->setFirstResult(($page - 1) * $limit);

        if ($platform) {
            $qb->andWhere('p.platform = :platform')->setParameter('platform', $platform);
        }

        return $qb->getQuery()->getResult();
    }

    public function countByProfile(BusinessProfile $profile, ?string $platform = null): int
    {
        $qb = $this->createQueryBuilder('p')
            ->select('COUNT(p.id)')
            ->where('p.businessProfile = :profile')
            ->setParameter('profile', $profile);

        if ($platform) {
            $qb->andWhere('p.platform = :platform')->setParameter('platform', $platform);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    /**
     * @return GeneratedPost[]
     */
    public function findScheduledForMonth(BusinessProfile $profile, int $year, int $month): array
    {
        $start = new \DateTimeImmutable("{$year}-{$month}-01 00:00:00");
        $end   = $start->modify('last day of this month')->setTime(23, 59, 59);

        return $this->createQueryBuilder('p')
            ->where('p.businessProfile = :profile')
            ->andWhere('p.scheduledAt >= :start')
            ->andWhere('p.scheduledAt <= :end')
            ->setParameter('profile', $profile)
            ->setParameter('start', $start)
            ->setParameter('end', $end)
            ->orderBy('p.scheduledAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}