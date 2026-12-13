<?php

namespace App\Repository;

use App\Entity\Feature;
use App\Entity\Organization;
use App\Entity\Path;
use App\Entity\Project;
use App\Entity\User;
use App\Exception\ProjectNotFoundException;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query\Expr\Join;
use Doctrine\Persistence\ManagerRegistry;

class ProjectRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        return parent::__construct($registry, Project::class);
    }









}
