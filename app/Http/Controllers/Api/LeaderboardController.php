<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\PersonalRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardController extends Controller
{
    /**
     * Menampilkan leaderboard dengan opsi:
     * - sort_by: absolute (default) | ratio
     * - weight_class: u59, u66, u74, u83, u93, u105, 105plus (atau custom min_weight & max_weight)
     * - gender: male | female
     */
    public function show(Request $request, string $slug): JsonResponse
    {
        $exercise = Exercise::where('slug', $slug)->firstOrFail();

        // 1. Tentukan Mode Pengurutan
        $sortBy = $request->query('sort_by', 'absolute'); // 'absolute' atau 'ratio'
        $gender = $request->query('gender');
        $weightClass = $request->query('weight_class');
        $minWeight = $request->query('min_weight');
        $maxWeight = $request->query('max_weight');

        // Tentukan kolom penentu ranking berdasarkan mode sort
        $orderColumn = ($sortBy === 'ratio') ? 'bw_ratio' : 'calculated_1rm';

        // 2. Siapkan Subquery dengan Window Function ROW_NUMBER()
        // bw_ratio dihitung: calculated_1rm / bodyweight_at_lift
        $subquery = PersonalRecord::query()
            ->select([
                'personal_records.*',
                DB::raw('ROUND(calculated_1rm / NULLIF(bodyweight_at_lift, 0), 2) as bw_ratio'),
                DB::raw("ROW_NUMBER() OVER (
                    PARTITION BY personal_records.user_id 
                    ORDER BY {$orderColumn} DESC, achieved_at ASC
                ) as rn")
            ])
            ->where('personal_records.exercise_id', $exercise->id);

        // Jika sort by ratio, abaikan data yang tidak memiliki bodyweight_at_lift
        if ($sortBy === 'ratio') {
            $subquery->whereNotNull('bodyweight_at_lift')->where('bodyweight_at_lift', '>', 0);
        }

        // 3. Query Utama Leaderboard
        $query = DB::query()
            ->fromSub($subquery, 'ranked')
            ->join('users', 'users.id', '=', 'ranked.user_id')
            ->where('rn', 1); // 1 user = 1 angkatan terbaiknya

        // --- Filter Gender ---
        if ($gender && in_array($gender, ['male', 'female'])) {
            $query->where('users.gender', $gender);
        }

        // --- Filter Weight Class Preset (Standar Powerlifting Pria Umum) ---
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

        // --- Filter Custom Min / Max Weight (Fleksibel) ---
        if ($minWeight) {
            $query->where('ranked.bodyweight_at_lift', '>=', (float) $minWeight);
        }
        if ($maxWeight) {
            $query->where('ranked.bodyweight_at_lift', '<=', (float) $maxWeight);
        }

        // Urutkan peringkat berdasarkan metrik yang dipilih
        $query->orderBy("ranked.{$orderColumn}", 'desc');

        $leaderboard = $query->select([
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
        ])->paginate(20)->withQueryString();

        // Tambahkan nomor peringkat (Rank #1, #2, dst.)
        $currentPage = $leaderboard->currentPage();
        $perPage = $leaderboard->perPage();

        $leaderboard->getCollection()->transform(function ($item, $index) use ($currentPage, $perPage) {
            $item->rank = (($currentPage - 1) * $perPage) + ($index + 1);
            return $item;
        });

        return response()->json([
            'status'   => 'success',
            'exercise' => [
                'id'        => $exercise->id,
                'name'      => $exercise->name,
                'slug'      => $exercise->slug,
            ],
            'meta' => [
                'sort_by'      => $sortBy,
                'weight_class' => $weightClass ?? 'all',
                'gender'       => $gender ?? 'all',
            ],
            'leaderboard' => $leaderboard,
        ]);
    }
}