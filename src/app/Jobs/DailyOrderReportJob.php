<?php

namespace App\Jobs;

use App\Mail\DailyOrderReportMail;
use App\Services\DailyOrderReportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class DailyOrderReportJob implements ShouldQueue
{
    use Queueable;

    public function handle(DailyOrderReportService $service)
    {
        $report = $service->generate();

        Mail::to('admin@admin.com')
            ->send(new DailyOrderReportMail($report));
    }
}
