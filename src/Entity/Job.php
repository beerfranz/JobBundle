<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'job')]
class Job implements JobInterface
{
    use JobTrait;

    public function __construct(int $totalSteps = 0)
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->totalSteps = $totalSteps;
    }
}
