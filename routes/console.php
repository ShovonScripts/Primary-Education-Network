<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

Schedule::command('backup:database --compress')->daily()->at('03:00')->withoutOverlapping();
Schedule::command('backup:storage')->weekly()->sundays()->at('04:00')->withoutOverlapping();

Schedule::command('queue:prune-failed')->daily()->at('05:00');
Schedule::command('queue:prune-batches')->daily()->at('05:30');

Schedule::call(function () {
    Cache::put('last_schedule_run', now(), now()->addDay());
})->everyMinute()->description('Track schedule health');
