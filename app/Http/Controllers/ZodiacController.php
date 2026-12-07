<?php

namespace App\Http\Controllers;

use App\Models\Zodiac;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ZodiacController extends Controller
{
    /**
     * Display the zodiac check form
     */
    public function index()
    {
        return view('zodiac.index');
    }

    /**
     * Check zodiac based on birth date
     */
    public function check(Request $request)
    {
        $request->validate([
            'birth_date' => 'required|date|before:today',
        ], [
            'birth_date.required' => 'Tanggal lahir harus diisi.',
            'birth_date.date' => 'Format tanggal tidak valid.',
            'birth_date.before' => 'Tanggal lahir harus sebelum hari ini.',
        ]);

        $birthDate = Carbon::parse($request->birth_date);

        // Redirect ke halaman hasil dengan parameter tanggal lahir
        return redirect()->route('zodiac.result', [
            'date' => $birthDate->format('Y-m-d')
        ]);
    }

    /**
     * Display zodiac result
     */
    public function result(Request $request)
    {
        // Get date from query parameter
        $dateParam = $request->query('date');

        if (!$dateParam) {
            return redirect()->route('zodiac.index')
                ->with('error', 'Silakan masukkan tanggal lahir terlebih dahulu.');
        }

        try {
            $birthDate = Carbon::parse($dateParam);
            $month = $birthDate->month;
            $day = $birthDate->day;

            $zodiac = Zodiac::getByBirthDate($month, $day);

            if (!$zodiac) {
                return redirect()->route('zodiac.index')
                    ->with('error', 'Zodiak tidak ditemukan untuk tanggal tersebut.');
            }

            return view('zodiac.result', [
                'zodiac' => $zodiac,
                'birth_date' => $birthDate->format('d F Y'),
            ]);
        } catch (\Exception $e) {
            return redirect()->route('zodiac.index')
                ->with('error', 'Format tanggal tidak valid.');
        }
    }

    /**
     * Display all zodiacs
     */
    public function all()
    {
        $zodiacs = Zodiac::orderBy('start_month')->orderBy('start_day')->get();
        return view('zodiac.all', compact('zodiacs'));
    }
}
