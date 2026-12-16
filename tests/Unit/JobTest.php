<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Tests\Unit;

use Beerfranz\JobBundle\Entity\Job;
use Beerfranz\JobBundle\Entity\JobInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class JobTest extends TestCase
{
    #[DataProvider('provideStatuses')]
    public function testIsFinished(string $status, bool $expected): void
    {
        $job = new Job();
        $job->setStatus($status);

        self::assertSame($expected, $job->isFinished());
    }

    public static function provideStatuses(): iterable
    {
        yield 'init' => [JobInterface::STATUS_INIT, false];
        yield 'pending' => [JobInterface::STATUS_PENDING, false];
        yield 'running' => [JobInterface::STATUS_RUNNING, false];
        yield 'succeeded' => [JobInterface::STATUS_SUCCEEDED, true];
        yield 'failed' => [JobInterface::STATUS_FAILED, true];
        yield 'canceled' => [JobInterface::STATUS_CANCELED, true];
    }
}
