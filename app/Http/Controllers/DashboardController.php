<?php

namespace App\Http\Controllers;

use App\Services\BotService;
use App\Services\StatsService;

class DashboardController extends Controller
{
    public function index(StatsService $stats, BotService $bot)
    {
        return view('dashboard', ['s' => $stats->snapshot(), 'feed' => $stats->feed(), 'ticker' => $stats->ticker(), 'greeting' => $bot->greeting()]);
    }
}
