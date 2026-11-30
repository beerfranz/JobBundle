<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Message;

use Beerfranz\JobBundle\Message\JobMessageTrait;
use Beerfranz\ExecutionContext\Messenger\Message;

class JobMessage extends Message
{
	use JobMessageTrait();
}
