
<?php

namespace Tests\Unit;

use App\Jobs\ProcessReport;
use PHPUnit\Framework\TestCase;

class QueueFailureTest extends TestCase
{
    public function test_report_job_has_three_attempts(): void
    {
        $job = new ProcessReport();

        $this->assertSame(3, $job->tries);
    }

    public function test_report_job_uses_progressive_backoff(): void
    {
        $job = new ProcessReport();

        $this->assertSame(
            [10, 30, 60],
            $job->backoff()
        );
    }
}
