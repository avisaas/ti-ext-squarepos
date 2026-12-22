<?php

declare(strict_types=1);

namespace IgniterLabs\SquarePOS\Jobs;

use IgniterLabs\SquarePOS\Models\SyncTask;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CompleteSyncJob implements ShouldQueue
{
    use Queueable;

    public function __construct(protected int $taskId) {}

    public function handle(): void
    {
        $task = SyncTask::query()->findOrFail($this->taskId);
        $task->finished_at = now();
        $task->markAsComplete();
    }
}
