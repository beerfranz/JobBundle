<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Service;

use Beerfranz\ExecutionContext\ExecutionContext;
use Beerfranz\JobBundle\Entity\Job;
use Beerfranz\JobBundle\Entity\JobInterface;
use Beerfranz\JobBundle\Message\JobMessage;
use Beerfranz\JobBundle\Dto\JobOutput;
use Beerfranz\JobBundle\Message\JobMessageInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;
use Symfony\Component\Uid\Uuid;
use Psr\Log\LoggerInterface;
use Monolog\Attribute\WithMonologChannel;


class JobService implements JobServiceInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly string $entityClass,
        private readonly ExecutionContext $executionContext,
        protected MessageBusInterface $bus,
        #[WithMonologChannel('job')]
        protected LoggerInterface $logger,
    ) {
    }

    public function createJob(int $totalSteps): JobInterface
    {
        $job = (new $this->entityClass($totalSteps))
            ->setCreatedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setCreatedAt(new \DateTimeImmutable())
            ->setStatus(Job::STATUS_INIT)
            ->setUuid(Uuid::v7())
        ;
        $this->saveJob($job);
        $this->logger->debug('Init job', [ 'jobId' => $job->getId() ]);
        return $job;
    }

    public function getJobByMessageId(string $messageId): JobInterface
    {
        $job = $this->entityManager
            ->getRepository($this->entityClass)
            ->findOneBy(['messageId' => $messageId]);

        if (null === $job) {
            throw new \RuntimeException(sprintf('No job found for message id "%s".', $messageId));
        }

        return $job;
    }

    public function getJobById(string $id): ?JobInterface
    {
        return $this->entityManager
            ->getRepository($this->entityClass)
            ->findOneBy(['uuid' => $id]);
    }

    public function saveJob(JobInterface $job): void
    {
        $this->entityManager->persist($job);
        $this->entityManager->flush();
    }

    public function deleteJob(JobInterface $job): void
    {
        $this->entityManager->remove($job);
        $this->entityManager->flush();
    }

    public function newMessage(JobInterface $job): JobMessageInterface
    {
        $message = $this->executionContext->newMessage(JobMessage::class);
        $message->setJobId($job->getIdentifier());
        return $message;
    }

    public function sendMessage(JobMessageInterface $message): void
    {
        $jobId = $message->getJobId();
        $job = $this->getJobById($jobId);
        $job->setStatus(Job::STATUS_PENDING)
            ->setUpdatedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setUpdatedAt(new \DateTimeImmutable())
        ;
        $this->saveJob($job);
        $this->logger->debug('Pending job', [ 'jobId' => $jobId ]);
        $this->bus->dispatch($message);
    }

    public function startJob(string $id): void
    {
        $job = $this->getJobById($id);
        $job->setStatus(Job::STATUS_RUNNING)
            ->setUpdatedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setUpdatedAt(new \DateTimeImmutable())
        ;
        $this->saveJob($job);
        $this->logger->info('Job running', [ 'jobId' => $id ]);
    }

    public function jobSucceeded(string $id, ?array $result = null): void
    {
        $job = $this->getJobById($id);
        $job->setStatus(Job::STATUS_SUCCEEDED)
            ->setUpdatedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setUpdatedAt(new \DateTimeImmutable())
            ->setResult($result)
            ->setProcessedSteps($job->getTotalSteps())
        ;
        $this->saveJob($job);
        $this->logger->info('Terminate job', [ 'jobId' => $id ]);
    }

    public function cancelJob(string $id, ?array $result = null): void
    {
        $job = $this->getJobById($id);
        $job->setStatus(Job::STATUS_CANCELED)
            ->setCanceledAt(new \DateTimeImmutable())
            ->setCanceledBy($this->executionContext->getUser()->getUserIdentifier())
            ->setResult($result)
        ;
        $this->saveJob($job);
        $this->logger->debug('Cancel job', [ 'jobId' => $jobId]);
    }

    public function jobFailed(string $id, ?array $result = null): void
    {
        $this->logger->warning('Job failed', [ 'jobId' => $id]);
        $job = $this->getJobById($id);
        $job->setStatus(Job::STATUS_FAILED)
            ->setFailedAt(new \DateTimeImmutable())
            ->setFailedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setResult($result)
        ;

        $this->saveJob($job);
    }

    public function handleMessage(JobMessageInterface $message): void
    {

        $jobId = $message->getJobId();
        $this->logger->debug('Handling job', [ 'jobId' => $jobId]);
        $this->startJob($jobId);
    }

    public function getJobOutput(Job $job, string $class = JobOutput::class): mixed
    {
        
        $out = new $class();
        $out->identifier = $job->getIdentifier();
        $out->createdAt = $job->getCreatedAt();
        $out->createdBy = $job->getCreatedBy();
        $out->status = $job->getStatus();
        $out->totalSteps = $job->getTotalSteps();
        $out->processedSteps = $job->getProcessedSteps();
        $out->progress = $job->getProgress();
        $out->finished = $job->isFinished();
        $out->data = $job->getData();
        $out->result = $job->getResult();

        return $out;
    }
}
