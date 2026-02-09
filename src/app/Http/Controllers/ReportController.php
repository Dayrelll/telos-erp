<?php

namespace App\Http\Controllers;

use App\Jobs\DailyOrderReportJob;

class ReportController extends Controller
{
    public function run()
    {
        dispatch(new DailyOrderReportJob());

        return back()->with('success', 'Relatório diário disparado com sucesso');
    }
}

