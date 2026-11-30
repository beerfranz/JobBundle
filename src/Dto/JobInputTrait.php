<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Dto;

use Symfony\Component\Serializer\Attribute\Groups;

trait JobInputTrait
{
    #[Groups(['job:write'])]
    protected int $totalSteps = 0;

    #[Groups(['job:write'])]
    protected array $data = [];

    public function getTotalSteps(): int
    {
        return $this->totalSteps;
    }

    public function setTotalSteps(int $totalSteps): self
    {
        $this->totalSteps = $totalSteps;

        return $this;
    }

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): self
    {
        $this->data = $data;

        return $this;
    }
}
