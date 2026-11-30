<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

trait JobOutputTrait
{
    #[Groups(['job:read'])]
    public string $identifier;

    #[Groups(['job:read'])]
    public \DateTimeInterface $createdAt;

    #[Groups(['job:read'])]
    public string $createdBy;

    #[Groups(['job:read'])]
    public string $status;

    #[Groups(['job:read'])]
    public int $totalSteps;

    #[Groups(['job:read'])]
    public int $processedStep;

    #[Groups(['job:read'])]
    public string $userMessage;

    #[Groups(['job:read'])]
    public string $adminMessage;

    #[Groups(['job:read'])]
    public float $progress;

    #[Groups(['job:read'])]
    public bool $finished;

    #[Groups(['job:read'])]
    public array $data;

    #[Groups(['job:read'])]
    public array $result;
}
