<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'job')]
class Job implements JobInterface
{
    use JobTrait;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $createdBy = null;

    #[ORM\Column(type: 'string', length: 20)]
    private string $status = self::STATUS_INIT;

    #[ORM\Column(type: 'integer')]
    private int $totalSteps = 0;

    #[ORM\Column(type: 'integer')]
    private int $processedSteps = 0;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $userMessage = null;

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $adminMessage = null;

    public function __construct(int $totalSteps = 0)
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->totalSteps = $totalSteps;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setCreatedBy(string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function setTotalSteps(int $totalSteps): self
    {
        $this->totalSteps = $totalSteps;

        return $this;
    }
}
