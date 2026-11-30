<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups;

trait JobTrait
{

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

    #[Groups(['job:read'])]
    public function getIdentifier(): string
    {
        return (string) $this->id;
    }

    #[Groups(['job:read'])]
    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }

    #[Groups(['job:read'])]
    public function getCreatedBy(): string
    {
        return (string) $this->createdBy;
    }

    #[Groups(['job:read'])]
    public function getStatus(): string
    {
        return $this->status;
    }

    #[Groups(['job:read'])]
    public function getTotalSteps(): int
    {
        return $this->totalSteps;
    }

    #[Groups(['job:read'])]
    public function getProcessedStep(): int
    {
        return $this->processedSteps;
    }

    #[Groups(['job:read'])]
    public function getUserMessage(): string
    {
        return (string) $this->userMessage;
    }

    #[Groups(['job:read'])]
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

    #[Groups(['job:read'])]
    public function getProgress(): float
    {
        if ($this->totalSteps === 0)
            return 0;
        return ($this->processedSteps / $this->totalSteps);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, [
            JobInterface::STATUS_CANCELED,
            JobInterface::STATUS_FAILED,
            JobInterface::STATUS_SUCCEEDED,
        ], true);
    }
}
