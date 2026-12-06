<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

interface JobInterface
{
    public const STATUS_INIT = 'init';
    public const STATUS_PENDING = 'pending';
    public const STATUS_RUNNING = 'running';
    public const STATUS_SUCCEEDED = 'succeeded';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELED = 'canceled';

    public function getIdentifier(): string;

    public function getCreatedAt(): \DateTimeInterface;
    public function getCreatedBy(): string;
    public function setCreatedBy(string $createdBy): self;

    public function getUpdatedAt(): \DateTimeInterface;
    public function getUpdatedBy(): string;
    public function setUpdatedBy(string $updatedBy): self;

    public function getCanceledAt(): \DateTimeInterface;
    public function getCanceledBy(): string;
    public function setCanceledBy(string $canceledBy): self;

    public function getFailedAt(): \DateTimeInterface;
    public function getFailedBy(): string;
    public function setFailedBy(string $failedBy): self;

    public function getStatus(): string;
    public function setStatus(string $status): self;
    
    public function getTotalSteps(): int;
    public function getProcessedSteps(): int;
    public function setProcessedSteps(int $stepCounter): self;
    public function incrementProcessedSteps(int $step = 1): self;

    public function getProgress(): float;
    public function isFinished(): bool;

    // public function getCallback(): array;
    // public function setCallback(array $result): self;

    public function getData(): ?array;
    public function setData(array $data): self;

    public function getResult(): ?array;
    public function setResult(array $result): self;


}
