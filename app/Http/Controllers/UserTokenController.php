<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\History;
use App\Models\BodyFatTest;
use App\Models\MbtiResult;

class UserTokenController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get all histories with tokens used
        $histories = History::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get body fat tests with tokens
        $bodyFatTests = BodyFatTest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($test) {
                return (object)[
                    'id' => $test->id,
                    'feature_type' => 'bmi',
                    'title' => 'Test Body Fat / BMI',
                    'tokens_used' => 1, // Default 1 token per test
                    'created_at' => $test->created_at,
                    'type' => 'bodyfat',
                    'original_id' => $test->id
                ];
            });

        // Get period logs with tokens
        $periodLogs = \App\Models\PeriodLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($log) {
                return (object)[
                    'id' => $log->id,
                    'feature_type' => 'haid',
                    'title' => 'Period Tracker - ' . date('d M Y', strtotime($log->start_date)),
                    'tokens_used' => 1,
                    'created_at' => $log->created_at,
                    'type' => 'period',
                    'original_id' => $log->id
                ];
            });

        // Get MBTI results with tokens
        $mbtiResults = MbtiResult::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($result) {
                return (object)[
                    'id' => 'mbti_' . $result->id,
                    'feature_type' => 'mbti',
                    'title' => 'Test MBTI - ' . strtoupper($result->type ?? ''),
                    'tokens_used' => (int) ($result->token_used ?? 1),
                    'created_at' => $result->created_at,
                    'type' => 'mbti',
                    'original_id' => $result->id
                ];
            });

        // Merge all collections
        $allTokenUsage = $histories->concat($bodyFatTests)->concat($periodLogs)->concat($mbtiResults)
            ->sortByDesc('created_at')
            ->values();

        // Calculate statistics
        $totalUsed = $allTokenUsage->sum('tokens_used');
        $currentBalance = $user->free_tokens ?? 0;
        $totalEarned = $totalUsed + $currentBalance;

        // Group by feature type for statistics
        $usageByFeature = $allTokenUsage->groupBy('feature_type')->map(function($items) {
            return [
                'count' => $items->count(),
                'tokens' => $items->sum('tokens_used')
            ];
        });

        return view('user.token.index', compact(
            'user',
            'allTokenUsage',
            'totalUsed',
            'currentBalance',
            'totalEarned',
            'usageByFeature'
        ));
    }
}
