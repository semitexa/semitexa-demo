<?php

declare(strict_types=1);

namespace Semitexa\Demo\Tests\Unit\Application\Job;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Semitexa\Demo\Application\Job\Scheduler\DemoAiTaskProcessorJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoConversionCalculatorJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoPageviewAggregatorJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoProductImportJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoReportGenerationJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoRetentionJob;
use Semitexa\Demo\Application\Job\Scheduler\DemoTopProductsRankerJob;
use Semitexa\Scheduler\Attribute\AsScheduledJob;

/**
 * demo's jobs live under Application/Job/Scheduler/, where ai:verify's job
 * placement rule expects them. The schedule row is found by its key and the
 * scheduler rewrites its class on the next sync; a run planned before the move
 * follows its key to the new class (semitexa-scheduler#41). So the key is what
 * the move must not change.
 */
final class DemoJobsKeepTheirScheduleKeysTest extends TestCase
{
    /** @return iterable<string, array{class-string, string}> */
    public static function jobs(): iterable
    {
        yield 'ai task processor' => [DemoAiTaskProcessorJob::class, 'demo.ai_task_processor'];
        yield 'report generation' => [DemoReportGenerationJob::class, 'demo.report_generation'];
        yield 'conversion calculator' => [DemoConversionCalculatorJob::class, 'demo.conversion_calculator'];
        yield 'pageview aggregator' => [DemoPageviewAggregatorJob::class, 'demo.pageview_aggregator'];
        yield 'top products ranker' => [DemoTopProductsRankerJob::class, 'demo.top_products_ranker'];
        yield 'product import' => [DemoProductImportJob::class, 'demo.product_import'];
        yield 'retention' => [DemoRetentionJob::class, 'demo.retention'];
    }

    /** @param class-string $class */
    #[Test]
    #[DataProvider('jobs')]
    public function the_job_keeps_its_schedule_key_after_the_move(string $class, string $key): void
    {
        $attributes = (new \ReflectionClass($class))->getAttributes(AsScheduledJob::class);

        self::assertCount(1, $attributes);
        self::assertSame($key, $attributes[0]->newInstance()->key);
    }
}
