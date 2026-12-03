# Laravel Queue Failure Diagnostics

A practical Laravel toolkit for identifying, logging, and troubleshooting failed background jobs.

## Overview

Laravel queues allow applications to process time-consuming tasks in the background. However, queue jobs can fail because of application exceptions, external API errors, worker timeouts, database connectivity issues, or incorrect queue configuration.

This repository demonstrates practical techniques for diagnosing queue failures, tracking exceptions, configuring retry strategies, and monitoring queue workers.

## Features

- Failed job event monitoring
- Exception logging
- Configurable retry attempts
- Retry backoff strategies
- Job failure callbacks
- Queue worker troubleshooting
- Failed job inspection
- Feature and unit testing examples

## Requirements

- PHP 8.2 or compatible with your Laravel version
- Laravel 11 or later
- Composer
- Database or Redis queue connection

## Installation

Create a Laravel application:

```bash
composer create-project laravel/laravel queue-diagnostics
```

Move into the project directory:

```bash
cd queue-diagnostics
```

Copy the example files into their corresponding Laravel application directories.

## Queue Configuration

Set your queue connection in the `.env` file.

For database queues:

```env
QUEUE_CONNECTION=database
```

Generate the queue tables if they are not already available:

```bash
php artisan make:queue-table
php artisan make:queue-failed-table
php artisan migrate
```

The failed jobs table stores information about jobs that have exhausted their allowed attempts.

## Failed Job Monitoring

Laravel dispatches a `JobFailed` event when a queued job fails.

This repository includes a listener that records:

- Queue connection
- Queue name
- Job class
- Job UUID
- Exception message

The listener is available in:

`app/Listeners/LogFailedQueueJob.php`

Register the listener in `AppServiceProvider` to receive failure events.

## Retry Configuration

Laravel supports retry attempts and backoff strategies.

Example:

```php
public int $tries = 3;

public function backoff(): array
{
    return [10, 30, 60];
}
```

This example retries a job up to three attempts with increasing delays between retries.

You can also configure retry behavior when starting a queue worker:

```bash
php artisan queue:work --tries=3 --backoff=10
```

Job-level configuration can override worker defaults.

## Handling Permanent Failures

A job can define a `failed()` method to perform cleanup or report a permanent failure.

Example:

```php
public function failed(?Throwable $exception): void
{
    Log::error('Report processing failed.', [
        'job' => static::class,
        'exception' => $exception?->getMessage(),
    ]);
}
```

Use this method for failure notifications, cleanup, or recording application-specific failure information.

Do not assume changes made to job properties during `handle()` are available inside `failed()`. Laravel creates a new job instance before calling the failure callback.

## Useful Artisan Commands

| Command | Purpose |
|---|---|
| `php artisan queue:work` | Start a queue worker |
| `php artisan queue:failed` | List failed jobs |
| `php artisan queue:retry all` | Retry all failed jobs |
| `php artisan queue:retry ID` | Retry a specific failed job |
| `php artisan queue:forget ID` | Delete a specific failed job record |
| `php artisan queue:flush` | Delete all failed job records |
| `php artisan queue:restart` | Gracefully restart workers |

Be careful when retrying all jobs or flushing failed job records in production.

## Common Queue Problems

### Jobs Are Not Processing

Check:

- Queue connection configuration.
- Whether a queue worker is running.
- Database or Redis connectivity.
- Queue name and worker options.
- Application logs.

### Jobs Keep Failing

Inspect the exception message and stack trace.

Common causes include:

- External API failures.
- Invalid job payloads.
- Missing database records.
- Incorrect environment configuration.
- Worker memory exhaustion.

### Jobs Execute More Than Once

Check the relationship between the worker timeout and the queue connection's `retry_after` setting.

For database and Redis queues, the worker timeout should be several seconds shorter than `retry_after`.

Otherwise, a job may become available for another worker while its original execution is still running.

Use idempotent job processing to prevent duplicate business operations.

### Queue Worker Stops Unexpectedly

Check:

- Worker process manager status.
- PHP memory limits.
- Worker timeout configuration.
- Application and system logs.
- Deployment restart procedures.

Use Supervisor or an appropriate process manager to keep production workers running.

## Testing

Run the complete test suite:

```bash
php artisan test
```

Run only the diagnostics tests:

```bash
php artisan test --filter=QueueFailureTest
```

The included test verifies the retry configuration of the example job.

## Production Checklist

- [ ] Failed jobs table is configured.
- [ ] Queue workers are supervised.
- [ ] Retry attempts are configured.
- [ ] Backoff strategy is appropriate.
- [ ] Worker timeout is configured.
- [ ] `retry_after` is greater than worker timeout.
- [ ] Job failures are logged.
- [ ] Failed jobs are periodically reviewed.
- [ ] Critical jobs are idempotent.
- [ ] External service failures are handled.
- [ ] Sensitive information is excluded from logs.
- [ ] Worker processes restart after deployment.

## Repository Structure

```text
laravel-queue-failure-diagnostics/
├── README.md
├── app/
│   ├── Jobs/
│   │   └── ProcessReport.php
│   └── Listeners/
│       └── LogFailedQueueJob.php
└── tests/
    └── Unit/
        └── QueueFailureTest.php
```

## References

- [Laravel Queues Documentation](https://laravel.com/docs/13.x/queues)
- [Laravel Events Documentation](https://laravel.com/docs/13.x/events)

## Contributing

Contributions are welcome.

Please include the Laravel version, PHP version, reproduction steps, and relevant exception details when reporting an issue.

## License

This project is available under the MIT License.
