<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Service;

use Beerfranz\JobBundle\Entity\JobInterface;
use Beerfranz\JobBundle\Message\JobMessageInterface;

interface JobServiceInterface
{
    public function createJob(int $totalSteps): JobInterface;

    public function getJobById(string $id): ?JobInterface;
    public function getJobByMessageId(string $messageId): JobInterface;

    public function saveJob(JobInterface $job): void;

    public function deleteJob(JobInterface $job): void;

    public function newMessage(JobInterface $job): JobMessageInterface;

    public function sendMessage(JobMessageInterface $message): void;

    public function startJob(string $jobId): void;
    public function jobSucceeded(string $jobId, ?array $result = null): void;
    public function jobFailed(string $jobId, ?array $result = null): void;
    public function cancelJob(string $jobId, ?array $result = null): void;
}
