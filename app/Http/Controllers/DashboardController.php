<?php

namespace App\Http\Controllers;

use App\Models\Personnel;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPersonnel = Personnel::query()->count();

        $firearmCounts = DB::table('firearms')
            ->leftJoin('personnel_firearm', 'personnel_firearm.firearm_id', '=', 'firearms.firearm_id')
            ->select('firearms.firearm_id as id', 'firearms.name', DB::raw('COUNT(DISTINCT personnel_firearm.personnel_id) as total'))
            ->groupBy('firearms.firearm_id', 'firearms.name')
            ->orderByDesc('total')
            ->orderBy('firearms.name')
            ->get();

        $rankCounts = DB::table('ranks')
            ->leftJoin('personnel_employment', 'personnel_employment.rank_id', '=', 'ranks.rank_id')
            ->select('ranks.rank_id as id', 'ranks.name', DB::raw('COUNT(DISTINCT personnel_employment.personnel_id) as total'))
            ->groupBy('ranks.rank_id', 'ranks.name')
            ->orderByDesc('total')
            ->orderBy('ranks.name')
            ->get();

        $eligibilityCounts = DB::table('eligibility_types')
            ->leftJoin('personnel_employment', 'personnel_employment.eligibility_id', '=', 'eligibility_types.eligibility_id')
            ->select('eligibility_types.eligibility_id as id', 'eligibility_types.name', DB::raw('COUNT(DISTINCT personnel_employment.personnel_id) as total'))
            ->groupBy('eligibility_types.eligibility_id', 'eligibility_types.name')
            ->orderByDesc('total')
            ->orderBy('eligibility_types.name')
            ->get();

        $courseCounts = DB::table('courses')
            ->leftJoin('personnel_training', 'personnel_training.course_id', '=', 'courses.course_id')
            ->select('courses.course_id as id', 'courses.name', DB::raw('COUNT(DISTINCT personnel_training.personnel_id) as total'))
            ->groupBy('courses.course_id', 'courses.name')
            ->orderByDesc('total')
            ->orderBy('courses.name')
            ->get();

        return view('dashboard', [
            'totalPersonnel' => $totalPersonnel,
            'firearmCounts' => $firearmCounts,
            'rankCounts' => $rankCounts,
            'eligibilityCounts' => $eligibilityCounts,
            'courseCounts' => $courseCounts,
            'maxFirearmCount' => max(1, (int) $firearmCounts->max('total')),
            'maxRankCount' => max(1, (int) $rankCounts->max('total')),
            'maxEligibilityCount' => max(1, (int) $eligibilityCounts->max('total')),
            'maxCourseCount' => max(1, (int) $courseCounts->max('total')),
        ]);
    }
}
