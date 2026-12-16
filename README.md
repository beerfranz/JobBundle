# Job Symfony bundle

Manage large processes (like import/export) by saving their state in a job entity.

A job entity is defined by:
- ID
- createdAt: timestamp
- createdBy: a string representing user identifier, using bundle Beerfranz/ExecutionContextBundle. That way, even anonymous process are linked to an user identifier.
- status: init (default status), pending, running, succeeded, failed, canceled.
- totalSteps: the number of steps to proceed.
- processedSteps: the counter of processed steps. processedSteps / totalSteps * 100 define the percentage of progression.
- userMessage: string containing informations for user.
- adminMessage: string containing informations for administrators.
- messages: array containing the identifiers of associated messages sent to messenger.
- data: array of the payload.
- result: array containing results.

## What this bundle do

- Create a doctrine entity Job.
- Provide a service to manipulate job.
- Provide a message class linked to the job by its identifier.


## What this bundle do NOT

- Process jobs: it's up to you to inject the `JobServiceInterface` in your message sender and handler.

## Status workflow

```mermaid

I[init<br>create job entity]
P[pending<br>job message is sent to messenger bus]
R[running<br>job message have been handled]
C[cancled]
F[failed<br>handler failed]
S[succeeded<br>handler succeeded]

I --> P
P --> R

I & P & R --> C
R --> F
R --> S

```

## Installation

Install bundle dependency
```bash
composer require beerfranz/job-bundle
```

### Register the bundle

```php
// config/bundles.php
return [
    // ...
    Beerfranz\JobBundle\JobBundle::class => ['all' => true],
];
```

### Configure the bundle

```yaml
# config/packages/beerfranz_job.yml
beerfranz_job:
    # Mode 1: use entity from the bundle
    entity_class: Beerfranz\JobBundle\Entity\Job
    api_platform:
        enabled: false
        job:
            state_provider: null   # service id of the StateProvider
            state_processor: null  # service id of the StateProcessor
```

### Messenger

Associate a transport to the message.

```yaml
# config/packages/messenger.yml
framework:
    messenger:
        transports:
        routing:
            'Beerfranz\JobBundle\Message\JobMessage': async
```
### API Platform (optional)

If `api_platform.enabled: true`, the bundle exposes the Job via two DTO:
- `Beerfranz\JobBundle\Dto\JobOutput` (read) — uses `JobOutputTrait`
- `Beerfranz\JobBundle\Dto\JobInput` (write) — uses `JobInputTrait`

You can reuse the traits to build your own DTOs.
Your custom `state_provider` / `state_processor` must produce/consume these DTOs.

### Define the Job entity

Multiple ways are available:
- let the bundle create the Job entity: TODO: define how (need config in doctrine.yml to add the bundle folder Entity ?)
- create your entity, with the trait JobTrait.
- create your own entity, implementing JobInterface.

## Reference

JobServiceInterface.php
```php
public function createJob(int $totalSteps): JobInterface
public function getJobByMessageId(string $messageId): JobInterface
public function saveJob(JobInterface $job): void
public function deleteJob(JobInterface $job): void
public function newMessage(JobInterface $job): JobMessageInterface
public function sendMessage(JobMessageInterface $message): void
public function getJobById(string $id): ?JobInterface
public function startJob(string $jobId): void;
public function terminateJob(string $jobId, ?array $result = null): void;
public function cancelJob(string $jobId, ?array $result = null): void;
```

JobInterface:
```php
public function getIdentifier(): string
public function getCreatedAt(): \DateTimeInterface
public function getCreatedBy(): string
public function getStatus(): string
public function getTotalSteps(): int
public function getProcessedStep(): int
public function getUserMessage(): string
public function getAdminMessage(): string
public function getProgress(): float
public function isFinished(): bool;
public function getData(): array;
public function getResult(): array;

public function setStatus(string $status): JobInterface
public function setProcessedStep(int $stepCounter): JobInterface
public function incrementProcessedStep(int ): JobInterface
public function setUserMessage(string $message): JobInterface
public function setAdminMessage(string $message): JobInterface
public function setData(array $data): JobInterface
public function setResult(array $result): JobInterface
```

JobMessageInterface:
```php
public function getJobId(): string
public function setJobId(string $jobIdentifier): JobMessageInterface
public function getMessageId(): string
```


## Tests

Folder `./tests/Unit`: unit tests
Folder `./test/Functional`: functional tests
