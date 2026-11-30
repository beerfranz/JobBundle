<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Message;

trait JobMessageTrait
{

	// Uniq ID of the job
	protected ?string $jobId = null;

	public function getJobId(): string
	{
		return $this->jobId;
	}

    public function setJobId(string $jobIdentifier): self
    {
    	$this->jobId = $jobIdentifier;
    	return $this;
    }

}
