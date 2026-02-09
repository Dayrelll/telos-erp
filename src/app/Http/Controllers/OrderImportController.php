<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\ImportOrdersJob;


class OrderImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        $path = $request->file('file')->store('imports');

        ImportOrdersJob::dispatch($path, $request->user());

        return redirect()->back()->with('success', 'Arquivo enviado para processamento');
    }
}
