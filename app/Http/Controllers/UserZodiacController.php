<?php

namespace App\Http\Controllers;

use App\Models\Zodiac;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserZodiacController extends Controller
{
    /**
     * Show zodiac dashboard for logged in user
     */
    public function index()
    {
        $user = Auth::user();

        // Get user's zodiac based on birthdate
        $birthdate = Carbon::parse($user->birthdate);
        $userZodiac = Zodiac::getByBirthDate($birthdate->month, $birthdate->day);

        return view('user.zodiac.index', compact('userZodiac'));
    }

    /**
     * Check zodiac by registered birthdate (use token)
     */
    public function checkMyZodiac()
    {
        $user = Auth::user();

        // Get zodiac (FREE - no token required)
        $birthdate = Carbon::parse($user->birthdate);
        $zodiac = Zodiac::getByBirthDate($birthdate->month, $birthdate->day);

        if (!$zodiac) {
            return redirect()->route('user.zodiac.index')
                ->with('error', 'Zodiac tidak ditemukan.');
        }

        // Save to history (0 tokens used)
        History::create([
            'user_id' => $user->id,
            'feature_type' => 'zodiac',
            'title' => 'Cek Zodiac (My Account)',
            'input_data' => [
                'type' => 'my_account',
                'birthdate' => $user->birthdate,
            ],
            'result_data' => [
                'zodiac_id' => $zodiac->id,
                'name' => $zodiac->name,
                'symbol' => $zodiac->symbol,
                'element' => $zodiac->element,
                'date_range' => "{$zodiac->start_month}/{$zodiac->start_day} - {$zodiac->end_month}/{$zodiac->end_day}",
                'description' => $zodiac->description,
                'characteristics' => $zodiac->characteristics,
                'strengths' => $zodiac->strengths,
                'weaknesses' => $zodiac->weaknesses,
                'lucky_number' => $zodiac->lucky_number,
                'lucky_color' => $zodiac->lucky_color,
            ],
            'tokens_used' => 0,
        ]);

        return view('user.zodiac.result', compact('zodiac', 'user'));
    }

    /**
     * Show form to check custom zodiac
     */
    public function customForm()
    {
        return view('user.zodiac.custom');
    }

    /**
     * Check zodiac by custom date (use token)
     */
    public function checkCustomZodiac(Request $request)
    {
        $user = Auth::user();

        // Validate
        $validated = $request->validate([
            'birth_month' => 'required|integer|min:1|max:12',
            'birth_day' => 'required|integer|min:1|max:31',
        ], [
            'birth_month.required' => 'Bulan lahir wajib dipilih',
            'birth_day.required' => 'Tanggal lahir wajib dipilih',
        ]);

        // Get zodiac (FREE - no token required)
        $zodiac = Zodiac::getByBirthDate($validated['birth_month'], $validated['birth_day']);

        if (!$zodiac) {
            return redirect()->route('user.zodiac.custom')
                ->with('error', 'Zodiac tidak ditemukan untuk tanggal tersebut.');
        }

        // Save to history (0 tokens used)
        History::create([
            'user_id' => $user->id,
            'feature_type' => 'zodiac',
            'title' => 'Cek Zodiac (Custom Date)',
            'input_data' => [
                'type' => 'custom',
                'birth_month' => $validated['birth_month'],
                'birth_day' => $validated['birth_day'],
            ],
            'result_data' => [
                'zodiac_id' => $zodiac->id,
                'name' => $zodiac->name,
                'symbol' => $zodiac->symbol,
                'element' => $zodiac->element,
                'date_range' => "{$zodiac->start_month}/{$zodiac->start_day} - {$zodiac->end_month}/{$zodiac->end_day}",
                'description' => $zodiac->description,
                'characteristics' => $zodiac->characteristics,
                'strengths' => $zodiac->strengths,
                'weaknesses' => $zodiac->weaknesses,
                'lucky_number' => $zodiac->lucky_number,
                'lucky_color' => $zodiac->lucky_color,
            ],
            'tokens_used' => 0,
        ]);

        return view('user.zodiac.result', compact('zodiac', 'user'));
    }

    /**
     * Show all zodiacs (free, no token needed)
     */
    public function all()
    {
        $zodiacs = Zodiac::orderBy('start_month')->orderBy('start_day')->get();
        return view('user.zodiac.all', compact('zodiacs'));
    }
}
