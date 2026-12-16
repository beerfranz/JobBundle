<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

trait JobOutputTrait
{
    #[Groups(['job:read'])]
    public ?string $identifier = null;

    #[Groups(['job:read'])]
    public ?\DateTimeInterface $createdAt = null;

    #[Groups(['job:read'])]
    public ?string $createdBy = null;

    #[Groups(['job:read'])]
    public ?string $status = null;

    #[Groups(['job:read'])]
    public ?int $totalSteps = null;

    #[Groups(['job:read'])]
    public ?int $processedSteps = null;

    #[Groups(['job:read'])]
    public ?string $userMessage = null;

    #[Groups(['job:read'])]
    public ?string $adminMessage = null;

    #[Groups(['job:read'])]
    public ?float $progress = null;

    #[Groups(['job:read'])]
    public ?bool $finished = null;

    #[Groups(['job:read'])]
    public ?array $data = null;

    #[Groups(['job:read'])]
    public ?array $result = null;
}
