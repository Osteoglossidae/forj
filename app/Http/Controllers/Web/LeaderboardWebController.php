<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\PersonalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardWebController extends Controller
{
    public function index(Request $request, ?string $slug = null)
    {
        // Ambil semua daftar latihan untuk navigasi tab
        $exercises = Exercise::orderBy('is_custom', 'asc')->orderBy('name', 'asc')->get();

        if ($exercises->isEmpty()) {
            return 'Silakan jalankan seeder terlebih dahulu (php artisan db:seed)';
        }

        // Jika tidak ada slug di URL, default ke latihan pertama
        $currentExercise = $slug 
            ? Exercise::where('slug', $slug)->firstOrFail() 
            : $exercises->first();

        // Parameter Filter
        $sortBy = $request->query('sort_by', 'absolute');
        $gender = $request->query('gender');
        $weightClass = $request->query('weight_class');

        $orderColumn = ($sortBy === 'ratio') ? 'bw_ratio' : 'calculated_1rm';

        // Query Leaderboard (1 User = 1 Best Lift)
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

        $query = DB::query()
            ->fromSub($subquery, 'ranked')
            ->join('users', 'users.id', '=', 'ranked.user_id')
            ->where('rn', 1);

        if ($gender && in_array($gender, ['male', 'female'])) {
            $query->where('users.gender', $gender);
        }

        if ($weightClass) {
            match ($weightClass) {
                'u59'     => $query->where('ranked.bodyweight_at_lift', '<=', 59),
                'u66'     => $query->whereBetween('ranked.bodyweight_at_lift', [59.01, 66]),
                'u74'     => $query->whereBetween('ranked.bodyweight_at_lift', [66.01, 74]),
                'u83'     => $query->whereBetween('ranked.bodyweight_at_lift', [74.01, 83]),
                'u93'     => $query->whereBetween('ranked.bodyweight_at_lift', [83.01, 93]),
                'u105'    => $query->whereBetween('ranked.bodyweight_at_lift', [93.01, 105]),
                '105plus' => $query->where('ranked.bodyweight_at_lift', '>', 105),
                default   => null,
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
                'users.name as user_name',
                'users.gender',
                'users.age',
            ])
            ->paginate(15)
            ->withQueryString();

        return view('leaderboard', compact('exercises', 'currentExercise', 'leaderboard', 'sortBy', 'gender', 'weightClass'));
    }
}