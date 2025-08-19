<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PromotionService;

class LeaderboardController extends Controller
{
    private PromotionService $service;

    public function __construct(PromotionService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $from = $request->query('from', '2025-06-18 00:00:00');
        $to = $request->query('to', '2025-06-25 00:00:00');
        $bonusPoints = (int)$request->query('bonus', 500);

        $leaderboard = $this->service->getLeaderboard($from, $to, $bonusPoints);

        return response()->json($leaderboard);
    }
}
