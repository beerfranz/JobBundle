<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Message;

use Beerfranz\ExecutionContext\Messenger\Message;
use Beerfranz\JobBundle\Message\JobMessageInterface;
use Beerfranz\JobBundle\Message\JobMessageTrait;

class JobMessage extends Message implements JobMessageInterface
{
	use JobMessageTrait;
}
