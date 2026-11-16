<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\PersonalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // 1. Ambil TOP 3 BEST LIFTS milik user (1 latihan = 1 PR terbaiknya)
        $topLiftsSubquery = PersonalRecord::query()
            ->select([
                'personal_records.*',
                DB::raw('ROW_NUMBER() OVER (PARTITION BY exercise_id ORDER BY calculated_1rm DESC, achieved_at ASC) as rn')
            ])
            ->where('user_id', $user->id);

        $top3Lifts = DB::query()
            ->fromSub($topLiftsSubquery, 'ranked')
            ->join('exercises', 'exercises.id', '=', 'ranked.exercise_id')
            ->where('rn', 1)
            ->orderBy('ranked.calculated_1rm', 'desc')
            ->limit(3)
            ->select([
                'exercises.name as exercise_name',
                'exercises.slug as exercise_slug',
                'ranked.calculated_1rm',
                'ranked.weight',
                'ranked.reps',
                'ranked.achieved_at',
            ])
            ->get();

        // 2. Total angkatan yang pernah dicatat oleh user
        $totalLogsCount = $user->personalRecords()->count();

        // 3. Data untuk Grafik Perubahan Berat Badan (Bodyweight Trend)
        // Ambil riwayat bodyweight_at_lift yang terisi, urutkan berdasarkan tanggal lama ke baru
        $prWeights = $user->personalRecords()
            ->whereNotNull('bodyweight_at_lift')
            ->where('bodyweight_at_lift', '>', 0)
            ->select(['achieved_at as date', 'bodyweight_at_lift as bw'])
            ->get();
        $galleryWeights = $user->progressGalleries()
            ->select(['logged_at as date', 'bodyweight as bw'])
            ->get();
        // Gabungkan kedua sumber, hapus duplikat tanggal, dan urutkan dari tanggal terlama ke terbaru
        $allWeightLogs = $prWeights->concat($galleryWeights)
            ->unique('date')
            ->sortBy('date')
            ->values();
        $bwChartDates = $allWeightLogs->map(fn($item) => date('d M Y', strtotime($item->date)));
        $bwChartValues = $allWeightLogs->pluck('bw');

        // 4. Data untuk Grafik Progres Kekuatan Angkatan (Strength Progress)
        // Ambil daftar gerakan yang pernah dicatat oleh user ini untuk opsi dropdown filter grafik
        $userExercises = Exercise::whereHas('personalRecords', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })->get();

        // Tentukan gerakan mana yang aktif di grafik (default ke gerakan pertama yang pernah dicatat user)
        $selectedExerciseId = $request->query('exercise_id', $userExercises->first()?->id);
        
        $strengthLogs = collect();
        $selectedExerciseName = 'Belum Ada Data';

        if ($selectedExerciseId) {
            $currentEx = Exercise::find($selectedExerciseId);
            $selectedExerciseName = $currentEx ? $currentEx->name : '';

            $strengthLogs = $user->personalRecords()
                ->where('exercise_id', $selectedExerciseId)
                ->orderBy('achieved_at', 'asc')
                ->select(['achieved_at', 'calculated_1rm', 'weight', 'reps'])
                ->get();
        }

        $strengthChartDates = $strengthLogs->pluck('achieved_at')->map(fn($d) => date('d M Y', strtotime($d)));
        $strengthChartValues = $strengthLogs->pluck('calculated_1rm');

        return view('dashboard', compact(
            'user',
            'top3Lifts',
            'totalLogsCount',
            'userExercises',
            'selectedExerciseId',
            'selectedExerciseName',
            'bwChartDates',
            'bwChartValues',
            'strengthChartDates',
            'strengthChartValues'
        ));
    }
}