<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Service;

use Beerfranz\ExecutionContextBundle\ExecutionContext;
use Beerfranz\JobBundle\Entity\Job;
use Beerfranz\JobBundle\Entity\JobInterface;
use Beerfranz\JobBundle\Message\JobMessage;
use Beerfranz\JobBundle\Message\JobMessageInterface;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

class JobService implements JobServiceInterface
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly string $entityClass,
        private readonly ExecutionContext $executionContext,
        protected MessageBusInterface $bus,
    ) {
    }

    public function createJob(int $totalSteps): JobInterface
    {
        $job = (new $this->entityClass($totalSteps))
            ->setCreatedBy($this->executionContext->getUser()->getUserIdentifier())
            ->setStatus(Job::STATUS_INIT)
        ;
        $this->saveJob($job);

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
        $this->bus->dispatch($message);
    }
}
