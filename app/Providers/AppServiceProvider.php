use App\Listeners\LogFailedQueueJob;
use Illuminate\Queue\Events\JobFailed;
use Illuminate\Support\Facades\Event;

public function boot(): void
{
    Event::listen(
        JobFailed::class,
        LogFailedQueueJob::class
    );
}
