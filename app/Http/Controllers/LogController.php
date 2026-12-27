<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;

class LogController extends Controller
{
    public function index()
    {
        return view('logs.index', ['logs' => ActivityLog::with('user:id,name')->latest()->paginate(25)]);
    }
}
