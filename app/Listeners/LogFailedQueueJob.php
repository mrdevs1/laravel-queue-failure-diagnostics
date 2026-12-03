
<?php

namespace App\Listeners;

use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Log;

class LogFailedQueueJob
{
    public function handle(JobFailed $event): void
    {
        Log::error('Queue job execution failed.', [
            'connection' => $event->connectionName,
            'queue' => $event->job->getQueue(),
            'job' => $event->job->resolveName(),
            'job_id' => $event->job->getJobId(),
            'exception' => $event->exception->getMessage(),
        ]);
    }
}
