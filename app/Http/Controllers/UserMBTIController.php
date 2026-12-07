<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\MbtiType;
use App\Models\MbtiQuestions;
use App\Models\MbtiResult;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class UserMBTIController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return view('user.mbti.index', compact('user'));
    }

    public function startTest()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Validasi token
        if ($user->free_tokens < 1) {
            return redirect()->route('user.mbti.index')->with('error', 'Token Anda tidak mencukupi! Silakan beli token terlebih dahulu.');
        }

        // Kurangi token DI AWAL
        $user->free_tokens = $user->free_tokens - 1;
        $user->save();

        // Hapus jawaban lama jika ada (fresh start) dari session
        Session::forget('mbti_answers');
        Session::forget('mbti_question_order');
        Session::forget('mbti_test_session_id');

        // Generate unique test session ID
        $testSessionId = 'mbti_' . $user->id . '_' . time();
        Session::put('mbti_test_session_id', $testSessionId);

        // RANDOMIZE PERTANYAAN DI SINI (hanya sekali saat mulai test)
        $questions = MbtiQuestions::inRandomOrder()->get();
        $questionIds = $questions->pluck('id')->toArray();

        // Simpan urutan pertanyaan ke session agar konsisten saat refresh
        Session::put('mbti_question_order', $questionIds);

        return redirect()->route('user.mbti.test');
    }

    public function testForm()
    {/** @var \App\Models\User $user */

        $user = Auth::user();

        // Ambil urutan pertanyaan dari session (sudah di-randomize saat startTest)
        $questionOrder = Session::get('mbti_question_order', []);

        if (empty($questionOrder)) {
            // Jika tidak ada urutan tersimpan (akses langsung tanpa klik mulai test)
            // Redirect ke halaman index
            return redirect()->route('user.mbti.index')
                ->with('error', 'Silakan klik tombol "Mulai Test" terlebih dahulu.');
        }

        // Load pertanyaan sesuai urutan yang tersimpan
        $questions = MbtiQuestions::whereIn('id', $questionOrder)
            ->get()
            ->sortBy(function($question) use ($questionOrder) {
                return array_search($question->id, $questionOrder);
            })
            ->values();

        // Cek sudah dijawab berapa dari session
        $answers = Session::get('mbti_answers', []);
        $answeredIds = array_keys($answers);

        // Ambil test session ID
        $testSessionId = Session::get('mbti_test_session_id', '');

        return view('user.mbti.test', [
            'questions' => $questions,
            'answeredIds' => $answeredIds,
            'testSessionId' => $testSessionId
        ]);
    }

    public function saveAnswer(Request $request)
    {/** @var \App\Models\User $user */

        $user = Auth::user();

        $request->validate([
            'question_id' => 'required|exists:mbti_questions,id',
            'value' => 'required|integer|min:1|max:5'
        ]);

        $question = MbtiQuestions::findOrFail($request->question_id);

        // Scoring logic:
        // Sangat Tidak Setuju = 1, Tidak Setuju = 2, Netral = 3, Setuju = 4, Sangat Setuju = 5
        // Untuk positive direction: nilai langsung
        // Untuk negative direction: nilai dibalik (1->5, 2->4, 3->3, 4->2, 5->1)

        $rawValue = $request->value;

        if ($question->direction == 'positive') {
            $score = $rawValue;
        } else {
            // Negative direction - reverse scoring
            $score = 6 - $rawValue;
        }

        // Save to session
        $answers = Session::get('mbti_answers', []);
        $answers[$question->id] = [
            'question_id' => $question->id,
            'value' => $rawValue,
            'score' => $score,
        ];
        Session::put('mbti_answers', $answers);

        $totalQuestions = MbtiQuestions::count();
        $answeredCount = count($answers);

        // Hanya return status, tidak auto-finish
        return response()->json([
            'status' => 'success',
            'answered' => $answeredCount,
            'total' => $totalQuestions
        ]);
    }

    private function calculateScore($userId)
    {
        $answers = Session::get('mbti_answers', []);
        $questions = MbtiQuestions::whereIn('id', array_keys($answers))->get()->keyBy('id');

        $scores = [
            'E' => 0, 'I' => 0,
            'S' => 0, 'N' => 0,
            'T' => 0, 'F' => 0,
            'J' => 0, 'P' => 0
        ];

        foreach ($answers as $questionId => $answer) {
            $question = $questions[$questionId];
            $dimension = $question->dimension;
            $score = $answer['score'];

            if ($dimension == 'EI') {
                // Score tinggi = Extraversion, Score rendah = Introversion
                if ($score >= 3) {
                    $scores['E'] += ($score - 3);
                } else {
                    $scores['I'] += (3 - $score);
                }
            } elseif ($dimension == 'SN') {
                if ($score >= 3) {
                    $scores['S'] += ($score - 3);
                } else {
                    $scores['N'] += (3 - $score);
                }
            } elseif ($dimension == 'TF') {
                if ($score >= 3) {
                    $scores['T'] += ($score - 3);
                } else {
                    $scores['F'] += (3 - $score);
                }
            } elseif ($dimension == 'JP') {
                if ($score >= 3) {
                    $scores['J'] += ($score - 3);
                } else {
                    $scores['P'] += (3 - $score);
                }
            }
        }

        return $scores;
    }

    private function determineType($scores)
    {
        $type = '';

        $type .= $scores['E'] > $scores['I'] ? 'E' : 'I';
        $type .= $scores['S'] > $scores['N'] ? 'S' : 'N';
        $type .= $scores['T'] > $scores['F'] ? 'T' : 'F';
        $type .= $scores['J'] > $scores['P'] ? 'J' : 'P';

        return $type;
    }

    public function showResult($id)
    {
        // Pakai 1 halaman saja: detail history MBTI
        $result = MbtiResult::where('user_id', Auth::id())->findOrFail($id);

        return redirect()->route('user.history.show', 'mbti_' . $result->id);
    }

    public function finishTest()
    {/** @var \App\Models\User $user */

        $user = Auth::user();

        $totalQuestions = MbtiQuestions::count();
        $answers = Session::get('mbti_answers', []);
        $answeredCount = count($answers);

        // Validasi semua pertanyaan sudah dijawab
        if ($answeredCount < $totalQuestions) {
            return response()->json([
                'success' => false,
                'message' => 'Anda belum menjawab semua pertanyaan'
            ], 400);
        }

        // Hitung score semua dimensi
        $scores = $this->calculateScore($user->id);

        // Tentukan type MBTI (ISFJ, dll)
        $type = $this->determineType($scores);

        // Ambil data master MBTI
        $mbtiType = MbtiType::where('type', $type)->first();

        if (!$mbtiType) {
            return response()->json([
                'success' => false,
                'message' => 'Tipe MBTI tidak ditemukan di database'
            ], 500);
        }

        // Simpan hasil MBTI (tidak perlu insert ke histories karena sudah di-map di UserHistoryController)
        $result = MbtiResult::create([
            'user_id' => $user->id,
            'mbti_type_id' => $mbtiType->id,
            'type' => $type,
            'token_used' => 1,
        ]);

        // Hapus jawaban sementara dari session
        Session::forget('mbti_answers');
        Session::forget('mbti_question_order');
        Session::forget('mbti_test_session_id');

        return response()->json([
            'success' => true,
            'result_id' => $result->id,
            'redirect' => route('user.mbti.result', $result->id)
        ]);
    }
}
