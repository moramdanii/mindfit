<?php

namespace App\Http\Controllers;

use App\Models\History;
use App\Models\BodyFatTest;
use App\Models\MbtiResult;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserHistoryController extends Controller
{
    /**
     * Display user's history
     */
    public function index()
    {
        $user = Auth::user();

        // Get zodiac histories
        $histories = History::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Get body fat test histories dan convert ke format History
        $bodyFatTests = BodyFatTest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($test) {
                return (object)[
                    'id' => 'bodyfat_' . $test->id,
                    'feature_type' => 'bmi',
                    'title' => 'Body Fat Test - ' . $test->category,
                    'tokens_used' => $test->tokens_used,
                    'created_at' => $test->created_at,
                    'type' => 'bodyfat',
                    'original_id' => $test->id
                ];
            });

        // Get MBTI test results and convert to History format
        $mbtiResults = MbtiResult::where('user_id', $user->id)
            ->with('mbtiType')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($result) {
                return (object)[
                    'id' => 'mbti_' . $result->id,
                    'feature_type' => 'mbti',
                    'title' => 'MBTI Test - ' . $result->type,
                    'tokens_used' => $result->token_used,
                    'created_at' => $result->created_at,
                    'type' => 'mbti',
                    'original_id' => $result->id
                ];
            });

        // Get period logs for token tracking (but don't display)
        $periodLogs = \App\Models\PeriodLog::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($log) {
                return (object)[
                    'id' => 'period_' . $log->id,
                    'feature_type' => 'haid',
                    'title' => 'Period Tracker - ' . date('d M Y', strtotime($log->start_date)),
                    'tokens_used' => 1,
                    'created_at' => $log->created_at,
                    'type' => 'period',
                    'original_id' => $log->id
                ];
            });

        // Gabungkan semua histories (including period for token tracking)
        $allHistories = $histories->concat($bodyFatTests)->concat($mbtiResults)->concat($periodLogs)
            ->sortByDesc('created_at')
            ->filter(function($history) {
                // Hide 'haid' from display but keep in data for token calculation
                return $history->feature_type !== 'haid';
            })->values();

        return view('user.history.index', compact('allHistories'));
    }

    /**
     * Show detail history
     */
    public function show($id)
    {
        $user = Auth::user();

        // Check if this is a MBTI result (format: mbti_123)
        if (str_starts_with($id, 'mbti_')) {
            $originalId = str_replace('mbti_', '', $id);
            $mbtiResult = MbtiResult::with('mbtiType')->where('user_id', $user->id)->findOrFail($originalId);

            // Pastikan mbtiType ter-load
            if (!$mbtiResult->mbtiType) {
                abort(404, 'MBTI Type not found');
            }

            // Convert to history-like object
            $history = (object)[
                'id' => $id,
                'feature_type' => 'mbti',
                'title' => 'MBTI Test - ' . $mbtiResult->type,
                'tokens_used' => $mbtiResult->token_used,
                'created_at' => $mbtiResult->created_at,
                'input_data' => null, // MBTI doesn't store input data separately
                'result_data' => [
                    'id' => $mbtiResult->id,
                    'type' => $mbtiResult->type,
                    'title' => $mbtiResult->mbtiType->name,
                    'img' => $mbtiResult->mbtiType->img,
                    'letter_meanings' => $mbtiResult->mbtiType->letter_meanings,
                    'description' => $mbtiResult->mbtiType->description,
                    'tagline' => $mbtiResult->mbtiType->tagline,
                    'strengths' => $mbtiResult->mbtiType->strengths,
                    'weaknesses' => $mbtiResult->mbtiType->weaknesses,
                    'recommended_careers' => $mbtiResult->mbtiType->recommended_careers
                ],
                'mbtiResult' => $mbtiResult
            ];
        } else {
            $history = History::where('user_id', $user->id)
                ->findOrFail($id);
        }

        return view('user.history.show', compact('history'));
    }
}
