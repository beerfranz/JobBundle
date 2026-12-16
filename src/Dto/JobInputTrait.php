<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

trait JobInputTrait
{
    #[Groups(['job:write'])]
    public int $totalSteps = 0;

    #[Groups(['job:write'])]
    public array $data = [];
}
