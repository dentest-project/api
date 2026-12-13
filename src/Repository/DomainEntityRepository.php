<?php

namespace App\Repository;

use App\Entity\DomainEntity;
use Doctrine\DBAL\Exception;
use App\Validator\DomainEntityFixtureCompatibilityGuard;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class DomainEntityRepository extends ServiceEntityRepository
{
    public function __construct(
        ManagerRegistry $registry,
        private readonly DomainEntityFixtureCompatibilityGuard $fixtureCompatibilityGuard
    )
    {
        parent::__construct($registry, DomainEntity::class);
    }


}
