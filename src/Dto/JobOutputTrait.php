<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

trait JobOutputTrait
{
    #[Groups(['job:read'])]
    protected string $identifier;

    #[Groups(['job:read'])]
    protected \DateTimeInterface $createdAt;

    #[Groups(['job:read'])]
    protected string $createdBy;

    #[Groups(['job:read'])]
    protected string $status;

    #[Groups(['job:read'])]
    protected int $totalSteps;

    #[Groups(['job:read'])]
    protected int $processedStep;

    #[Groups(['job:read'])]
    protected string $userMessage;

    #[Groups(['job:read'])]
    protected string $adminMessage;

    #[Groups(['job:read'])]
    protected float $progress;

    #[Groups(['job:read'])]
    protected bool $finished;

    #[Groups(['job:read'])]
    protected array $data;

    #[Groups(['job:read'])]
    protected array $result;

    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    public function setIdentifier(string $identifier): self
    {
        $this->identifier = $identifier;

        return $this;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeInterface $createdAt): self
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function getTotalSteps(): int
    {
        return $this->totalSteps;
    }

    public function setTotalSteps(int $totalSteps): self
    {
        $this->totalSteps = $totalSteps;

        return $this;
    }

    public function getProcessedStep(): int
    {
        return $this->processedStep;
    }

    public function setProcessedStep(int $processedStep): self
    {
        $this->processedStep = $processedStep;

        return $this;
    }

    public function getUserMessage(): string
    {
        return $this->userMessage;
    }

    public function setUserMessage(string $userMessage): self
    {
        $this->userMessage = $userMessage;

        return $this;
    }

    public function getAdminMessage(): string
    {
        return $this->adminMessage;
    }

    public function setAdminMessage(string $adminMessage): self
    {
        $this->adminMessage = $adminMessage;

        return $this;
    }

    public function getProgress(): float
    {
        return $this->progress;
    }

    public function setProgress(float $progress): self
    {
        $this->progress = $progress;

        return $this;
    }

    public function isFinished(): bool
    {
        return $this->finished;
    }

    public function setFinished(bool $finished): self
    {
        $this->finished = $finished;

        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): self
    {
        $this->data = $data;

        return $this;
    }

    public function getResult(): array
    {
        return $this->result;
    }

    public function setResult(array $result): self
    {
        $this->result = $result;

        return $this;
    }
}
