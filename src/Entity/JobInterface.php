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

    public function getStatus(): string;

    public function getTotalSteps(): int;

    public function getProcessedStep(): int;

    public function getUserMessage(): string;

    public function getAdminMessage(): string;

    public function setStatus(string $status): self;

    public function setProcessedStep(int $stepCounter): self;

    public function incrementProcessedStep(int $step = 1): self;

    public function setUserMessage(string $message): self;

    public function setAdminMessage(string $message): self;

    public function getProgress(): float;

    public function isFinished(): bool;

    public function getData(): array;

    public function setData(array $data): self;

    public function getResult(): array;

    public function setResult(array $result): self;
}
