<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

interface JobOutputInterface
{
    public function getIdentifier(): string;

    public function setIdentifier(string $identifier): self;

    public function getCreatedAt(): \DateTimeInterface;

    public function setCreatedAt(\DateTimeInterface $createdAt): self;

    public function getCreatedBy(): string;

    public function setCreatedBy(string $createdBy): self;

    public function getStatus(): string;

    public function setStatus(string $status): self;

    public function getTotalSteps(): int;

    public function setTotalSteps(int $totalSteps): self;

    public function getProcessedSteps(): int;

    public function setProcessedSteps(int $processedSteps): self;

    public function getUserMessage(): string;

    public function setUserMessage(string $userMessage): self;

    public function getAdminMessage(): string;

    public function setAdminMessage(string $adminMessage): self;

    public function getProgress(): float;

    public function setProgress(float $progress): self;

    public function isFinished(): bool;

    public function setFinished(bool $finished): self;

    public function getData(): array;

    public function setData(array $data): self;

    public function getResult(): array;

    public function setResult(array $result): self;
}
