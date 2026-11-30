<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

interface JobInputInterface
{
    public function getTotalSteps(): int;

    public function setTotalSteps(int $totalSteps): self;

    public function getData(): array;

    public function setData(array $data): self;
}
