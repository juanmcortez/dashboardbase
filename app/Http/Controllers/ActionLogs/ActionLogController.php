<?php

namespace App\Http\Controllers\ActionLogs;

use App\Http\Controllers\Controller;
use App\Models\ActionLogs\ActionLog;
use Illuminate\View\View;

class ActionLogController extends Controller
{
    public function index(): View
    {
        $logs = ActionLog::query()
            ->with('actor')
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('action-logs.index', [
            'logs' => $logs,
        ]);
    }
}
