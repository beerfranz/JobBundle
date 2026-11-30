<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

trait JobTrait
{

    public const STATUS_PENDING = 'pending';
    public const STATUS_RUNNING = 'running';
    public const STATUS_SUCCEEDED = 'succeeded';
    public const STATUS_FAILED = 'failed';
    public const STATUS_CANCELED = 'canceled';

    #[ORM\Column(type: 'jsonb')]
    private array $data = [];

    #[ORM\Column(type: 'jsonb')]
    private array $result = [];

    public function setData(array $data = []): self
    {
        $this->data = $data;
        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setResult(array $result = []): self
    {
        $this->result = $result;
        return $this;
    }

    public function getResult(): array
    {
        return $this->result;
    }

    public function getIdentifier(): string
    {
        return (string) $this->id;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    public function getCreatedBy(): string
    {
        return (string) $this->createdBy;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getTotalSteps(): int
    {
        return $this->totalSteps;
    }

    public function getProcessedStep(): int
    {
        return $this->processedSteps;
    }

    public function getUserMessage(): string
    {
        return (string) $this->userMessage;
    }

    public function getAdminMessage(): string
    {
        return (string) $this->adminMessage;
    }

    public function setStatus(string $status): self
    {
        $this->status = $status;

        return $this;
    }

    public function setProcessedStep(int $stepCounter): self
    {
        $this->processedSteps = $stepCounter;

        return $this;
    }

    public function incrementProcessedStep(int $step = 1): self
    {
        $this->processedSteps += $step;

        return $this;
    }

    public function setUserMessage(string $message): self
    {
        $this->userMessage = $message;

        return $this;
    }

    public function setAdminMessage(string $message): self
    {
        $this->adminMessage = $message;

        return $this;
    }

    public function getProgress(): float
    {
        if ($this->totalSteps === 0)
            return 0;
        return ($this->processedSteps / $this->totalSteps);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [self::STATUS_CANCELED, self::STATUS_FAILED, self::STATUS_SUCCEEDED]);
    }
}
