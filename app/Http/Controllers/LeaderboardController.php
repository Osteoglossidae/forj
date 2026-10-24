<?php

namespace App\Http\Controllers;

use App\Models\Exercise;
use App\Models\PersonalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    public function index(Request $request, ?string $slug = null)
    {
        // 1. Ambil semua latihan untuk navigasi tab
        $exercises = Exercise::orderBy('is_custom', 'asc')->orderBy('name', 'asc')->get();

        if ($exercises->isEmpty()) {
            return 'Silakan jalankan seeder terlebih dahulu via terminal: php artisan db:seed';
        }

        // 2. Tentukan latihan yang sedang dibuka (default ke latihan pertama jika slug kosong)
        $currentExercise = $slug 
            ? Exercise::where('slug', $slug)->firstOrFail() 
            : $exercises->first();

        // 3. Baca filter dari URL query string
        $sortBy      = $request->query('sort_by', 'absolute'); // 'absolute' atau 'ratio'
        $gender      = $request->query('gender');
        $weightClass = $request->query('weight_class');

        $orderColumn = ($sortBy === 'ratio') ? 'bw_ratio' : 'calculated_1rm';

        // 4. Subquery: Ambil 1 angkatan terbaik per user menggunakan ROW_NUMBER()
        $subquery = PersonalRecord::query()
            ->select([
                'personal_records.*',
                DB::raw('ROUND(calculated_1rm / NULLIF(bodyweight_at_lift, 0), 2) as bw_ratio'),
                DB::raw("ROW_NUMBER() OVER (
                    PARTITION BY personal_records.user_id 
                    ORDER BY {$orderColumn} DESC, achieved_at ASC
                ) as rn")
            ])
            ->where('personal_records.exercise_id', $currentExercise->id);

        if ($sortBy === 'ratio') {
            $subquery->whereNotNull('bodyweight_at_lift')->where('bodyweight_at_lift', '>', 0);
        }

        // 5. Query utama menggabungkan data user
        $query = DB::query()
            ->fromSub($subquery, 'ranked')
            ->join('users', 'users.id', '=', 'ranked.user_id')
            ->where('rn', 1);

        // Filter Gender jika dipilih
        if ($gender && in_array($gender, ['male', 'female'])) {
            $query->where('users.gender', $gender);
        }

        // Filter Weight Class jika dipilih
        if ($weightClass) {
            match ($weightClass) {
                'u55'    => $query->where('ranked.bodyweight_at_lift', '<=', 55),
                'u60'    => $query->whereBetween('ranked.bodyweight_at_lift', [55.01, 60]),
                'u65'    => $query->whereBetween('ranked.bodyweight_at_lift', [60.01, 65]),
                'u70'    => $query->whereBetween('ranked.bodyweight_at_lift', [65.01, 70]),
                'u75'    => $query->whereBetween('ranked.bodyweight_at_lift', [70.01, 75]),
                'u80'    => $query->whereBetween('ranked.bodyweight_at_lift', [75.01, 80]),
                'u85'    => $query->whereBetween('ranked.bodyweight_at_lift', [80.01, 85]),
                '85plus' => $query->where('ranked.bodyweight_at_lift', '>', 85),
                default  => null,
            };
        }

        $leaderboard = $query->orderBy("ranked.{$orderColumn}", 'desc')
            ->select([
                'ranked.id as record_id',
                'ranked.calculated_1rm',
                'ranked.weight',
                'ranked.reps',
                'ranked.bodyweight_at_lift',
                'ranked.bw_ratio',
                'ranked.youtube_url',
                'ranked.achieved_at',
                'users.id as user_id',
                'users.name as user_name',
                'users.gender',
                'users.age',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('leaderboard', compact(
            'exercises', 
            'currentExercise', 
            'leaderboard', 
            'sortBy', 
            'gender', 
            'weightClass'
        ));
    }
}