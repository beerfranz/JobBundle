<?php

declare(strict_types=1);

namespace Beerfranz\JobBundle\Tests\Unity;

use Beerfranz\JobBundle\Entity\Job;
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
        yield 'pending' => [Job::STATUS_PENDING, false];
        yield 'running' => [Job::STATUS_RUNNING, false];
        yield 'succeeded' => [Job::STATUS_SUCCEEDED, true];
        yield 'failed' => [Job::STATUS_FAILED, true];
        yield 'canceled' => [Job::STATUS_CANCELED, true];
    }
}
