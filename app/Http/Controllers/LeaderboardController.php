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
        // Ambil semua latihan untuk navigasi tab
        $exercises = Exercise::orderBy('is_custom', 'asc')->orderBy('name', 'asc')->get();

        if ($exercises->isEmpty()) {
            return 'Data kosong';
        }

        // Tentukan latihan yang sedang dibuka (default ke latihan pertama jika slug kosong)
        $currentExercise = $slug 
            ? Exercise::where('slug', $slug)->firstOrFail() 
            : $exercises->first();

        // Baca filter dari URL query string
        $sortBy      = $request->query('sort_by', 'absolute');
        $gender      = $request->query('gender');
        $weightClass = $request->query('weight_class');

        $ratioExpression = 'ROUND(calculated_1rm / NULLIF(bodyweight_at_lift, 0), 2)';
        $windowOrderExpr = ($sortBy === 'ratio') ? $ratioExpression : 'calculated_1rm';
        $orderColumn     = ($sortBy === 'ratio') ? 'bw_ratio' : 'calculated_1rm';

        // Subquery: Ambil 1 angkatan terbaik per user menggunakan ROW_NUMBER()
        $subquery = PersonalRecord::query()
            ->select([
                'personal_records.*',
                DB::raw("{$ratioExpression} as bw_ratio"),
                DB::raw("ROW_NUMBER() OVER (
                    PARTITION BY personal_records.user_id 
                    ORDER BY {$windowOrderExpr} DESC, achieved_at ASC
                ) as rn")
            ])
            ->where('personal_records.exercise_id', $currentExercise->id)
            ->where('personal_records.status', 'approved');

        if ($sortBy === 'ratio') {
            $subquery->whereNotNull('bodyweight_at_lift')->where('bodyweight_at_lift', '>', 0);
        }

        // Query utama menggabungkan data user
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
                'users.avatar_path',
                'users.gender',
                'users.age',
            ])
            ->paginate(10)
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