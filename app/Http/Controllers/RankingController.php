<?php

namespace App\Http\Controllers;

use App\Services\RankingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RankingController extends Controller
{
    public function stories(Request $request, RankingService $rankingService): View
    {
        $period = $rankingService->normalizePeriod($request->query('period', 'week'));
        $stories = $rankingService->paginateStoryRankings($period, 25)->withQueryString();

        return view('pages.frontend.story-rankings', [
            'title' => 'Story Rankings - Tamil Novels Hub',
            'period' => $period,
            'periods' => RankingService::PERIODS,
            'stories' => $stories,
        ]);
    }

    public function writers(Request $request, RankingService $rankingService): View
    {
        $period = $rankingService->normalizePeriod($request->query('period', 'all'));
        $writers = $rankingService->paginateWriterRankings($period, 25)->withQueryString();

        return view('pages.frontend.writer-rankings', [
            'title' => 'Top Ranked Writers - Tamil Novels Hub',
            'period' => $period,
            'periods' => RankingService::PERIODS,
            'writers' => $writers,
        ]);
    }
}
