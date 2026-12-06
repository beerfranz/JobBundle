<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Entity;

use Beerfranz\JobBundle\Entity\JobInterface;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

trait JobTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'uuid', unique: true)]
    protected ?Uuid $uuid = null;

    #[ORM\Column(type: 'string', length: 20)]
    private string $status = JobInterface::STATUS_INIT;

    #[ORM\Column(type: 'integer')]
    private int $totalSteps = 0;

    #[ORM\Column(type: 'integer')]
    private int $processedSteps = 0;

    #[ORM\Column(type: 'datetime_immutable')]
    private \DateTimeImmutable $createdAt;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $createdBy = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $updatedBy = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $canceledAt = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $canceledBy = null;

    #[ORM\Column(type: 'datetime_immutable', nullable: true)]
    private ?\DateTimeImmutable $failedAt = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $failedBy = null;

    #[ORM\Column(type: 'jsonb', nullable: true)]
    private ?array $data = null;

    #[ORM\Column(type: 'jsonb', nullable: true)]
    private ?array $result = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setData(array $data = []): self
    {
        $this->data = $data;
        return $this;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setResult(array $result = []): self
    {
        $this->result = $result;
        return $this;
    }

    public function getResult(): ?array
    {
        return $this->result;
    }

    public function setUuid(Uuid $uuid): self
    {
        $this->uuid = $uuid;
        return $this;
    }

    public function getUuid(): Uuid
    {
        return $this->uuid;
    }

    public function getIdentifier(): string
    {
        return $this->uuid->toString();
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }
    public function setCreatedAt(\DateTimeInterface $at): self
    {
        $this->createdAt = $at;
        return $this;
    }

    public function getCreatedBy(): string
    {
        return (string) $this->createdBy;
    }
    public function setCreatedBy(string $createdBy): self
    {
        $this->createdBy = $createdBy;

        return $this;
    }

    public function getUpdatedAt(): \DateTimeInterface
    {
        return $this->updatedAt;
    }
    public function setUpdatedAt(\DateTimeInterface $at): self
    {
        $this->updatedAt = $at;
        return $this;
    }
    public function getUpdatedBy(): string
    {
        return $this->updatedBy;
    }
    public function setUpdatedBy(string $updatedBy): self
    {
        $this->updatedBy = $updatedBy;
        return $this;
    }

    public function getCanceledAt(): \DateTimeInterface
    {
        return $this->canceledAt();
    }
    public function setCanceledAt(\DateTimeInterface $at): self
    {
        $this->canceledAt = $at;
        return $this;
    }
    public function getCanceledBy(): string
    {
        return $this->canceledBy;
    }
    public function setCanceledBy(string $canceledBy): self
    {
        $this->canceledBy = $canceledBy;
        return $this;
    }

    public function getFailedAt(): \DateTimeInterface
    {
        return $this->failedAt();
    }
    public function setFailedAt(\DateTimeInterface $at): self
    {
        $this->failedAt = $at;
        return $this;
    }
    public function getFailedBy(): string
    {
        return $this->failedBy;
    }
    public function setFailedBy(string $failedBy): self
    {
        $this->failedBy = $failedBy;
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

    public function getProcessedSteps(): int
    {
        return $this->processedSteps;
    }

    public function setProcessedSteps(int $stepCounter): self
    {
        $this->processedSteps = $stepCounter;

        return $this;
    }

    public function incrementProcessedSteps(int $step = 1): self
    {
        $this->processedSteps += $step;

        return $this;
    }

    public function getUserMessage(): string
    {
        return (string) $this->userMessage;
    }

    public function getAdminMessage(): string
    {
        return (string) $this->adminMessage;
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
        return in_array($this->status, [
            JobInterface::STATUS_CANCELED,
            JobInterface::STATUS_FAILED,
            JobInterface::STATUS_SUCCEEDED,
        ], true);
    }
}
