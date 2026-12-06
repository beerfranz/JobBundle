<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Message;

interface JobMessageInterface
{
    public function getJobId(): string;

    public function setJobId(string $jobIdentifier): self;

    public function getMessageId(): ?string;
}
