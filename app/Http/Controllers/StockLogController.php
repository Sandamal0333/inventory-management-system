<?php

namespace App\Http\Controllers;

use App\Models\StockLog;

class StockLogController extends Controller
{
    public function index()
    {
        $logs = StockLog::with('product', 'user')
            ->latest()
            ->paginate(10);

        return view('stock_logs.index', compact('logs'));
    }
}