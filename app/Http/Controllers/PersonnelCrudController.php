<?php

namespace App\Http\Controllers;

use App\Models\Dropdown\Course;
use App\Models\Dropdown\EligibilityType;
use App\Models\Dropdown\Firearm;
use App\Models\Dropdown\Rank;
use App\Models\Personnel;
use App\Models\PersonnelEmployment;
use App\Models\PersonnelFirearm;
use App\Models\PersonnelTraining;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonnelCrudController extends Controller
{
    public function index()
    {
        return view('personnel.index', [
            'ranks' => Rank::query()->orderBy('name')->get(['rank_id', 'name']),
            'eligibilities' => EligibilityType::query()->orderBy('name')->get(['eligibility_id', 'name']),
            'courses' => Course::query()->orderBy('name')->get(['course_id', 'name']),
            'firearms' => Firearm::query()->orderBy('name')->get(['firearm_id', 'name']),
        ]);
    }

    public function items(): JsonResponse
    {
        $personnels = Personnel::query()
            ->with(['employment.rank', 'employment.eligibilityType', 'trainings.course', 'firearms.firearm'])
            ->orderByDesc('personnel_id')
            ->get()
            ->map(function (Personnel $personnel) {
                $employment = $personnel->employment;
                $training = $personnel->trainings->first();
                $firearm = $personnel->firearms->first();

                return [
                    'personnel_id' => $personnel->personnel_id,
                    'fname' => $personnel->fname,
                    'mname' => $personnel->mname,
                    'lname' => $personnel->lname,
                    'suffix_name' => $personnel->suffix_name,
                    'full_name' => $this->buildFullName(
                        $personnel->fname,
                        $personnel->mname,
                        $personnel->lname,
                        $personnel->suffix_name,
                        $personnel->name,
                    ),
                    'birthday' => optional($personnel->birthday)->format('Y-m-d'),
                    'contact_number' => $personnel->contact_number,
                    'weight' => $personnel->weight,

                    'rank_id' => $employment?->rank_id,
                    'rank_name' => $employment?->rank?->name,
                    'badge_no' => $employment?->badge_no,
                    'payslip_account' => $employment?->payslip_account,
                    'date_entered_service' => optional($employment?->date_entered_service)->format('Y-m-d'),
                    'last_promotion_date' => optional($employment?->last_promotion_date)->format('Y-m-d'),
                    'highest_mandatory_training_date' => optional($employment?->highest_mandatory_training_date)->format('Y-m-d'),
                    'eligibility_id' => $employment?->eligibility_id,
                    'eligibility_name' => $employment?->eligibilityType?->name,

                    'course_id' => $training?->course_id,
                    'course_name' => $training?->course?->name,
                    'completion_date' => optional($training?->completion_date)->format('Y-m-d'),

                    'firearm_id' => $firearm?->firearm_id,
                    'firearm_name' => $firearm?->firearm?->name,
                    'serial_number' => $firearm?->serial_number,
                ];
            })
            ->values();

        return response()->json(['data' => $personnels]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatePayload($request);
        $fullName = $this->buildFullName(
            $validated['fname'],
            $validated['mname'] ?? null,
            $validated['lname'],
            $validated['suffix_name'] ?? null,
            null,
        );

        $personnel = DB::transaction(function () use ($validated, $fullName) {
            $personnel = Personnel::query()->create([
                'name' => $fullName,
                'fname' => $validated['fname'],
                'mname' => $validated['mname'] ?? null,
                'lname' => $validated['lname'],
                'suffix_name' => $validated['suffix_name'] ?? null,
                'birthday' => $validated['birthday'],
                'contact_number' => $validated['contact_number'],
                'weight' => $validated['weight'],
            ]);

            PersonnelEmployment::query()->create([
                'personnel_id' => $personnel->personnel_id,
                'rank_id' => $validated['rank_id'],
                'badge_no' => $validated['badge_no'],
                'payslip_account' => $validated['payslip_account'],
                'date_entered_service' => $validated['date_entered_service'],
                'last_promotion_date' => $validated['last_promotion_date'],
                'highest_mandatory_training_date' => $validated['highest_mandatory_training_date'],
                'eligibility_id' => $validated['eligibility_id'],
            ]);

            if (! empty($validated['course_id'])) {
                PersonnelTraining::query()->create([
                    'personnel_id' => $personnel->personnel_id,
                    'course_id' => $validated['course_id'],
                    'completion_date' => $validated['completion_date'],
                ]);
            }

            if (! empty($validated['firearm_id'])) {
                PersonnelFirearm::query()->create([
                    'personnel_id' => $personnel->personnel_id,
                    'firearm_id' => $validated['firearm_id'],
                    'serial_number' => $validated['serial_number'],
                ]);
            }

            return $personnel;
        });

        return response()->json([
            'message' => 'Personnel record created.',
            'data' => ['personnel_id' => $personnel->personnel_id],
        ], 201);
    }

    public function update(Request $request, int $personnelId): JsonResponse
    {
        $validated = $this->validatePayload($request);

        $personnel = Personnel::query()->findOrFail($personnelId);
        $fullName = $this->buildFullName(
            $validated['fname'],
            $validated['mname'] ?? null,
            $validated['lname'],
            $validated['suffix_name'] ?? null,
            $personnel->name,
        );

        DB::transaction(function () use ($personnel, $validated, $fullName) {
            $personnel->update([
                'name' => $fullName,
                'fname' => $validated['fname'],
                'mname' => $validated['mname'] ?? null,
                'lname' => $validated['lname'],
                'suffix_name' => $validated['suffix_name'] ?? null,
                'birthday' => $validated['birthday'],
                'contact_number' => $validated['contact_number'],
                'weight' => $validated['weight'],
            ]);

            $personnel->employment()->updateOrCreate(
                ['personnel_id' => $personnel->personnel_id],
                [
                    'rank_id' => $validated['rank_id'],
                    'badge_no' => $validated['badge_no'],
                    'payslip_account' => $validated['payslip_account'],
                    'date_entered_service' => $validated['date_entered_service'],
                    'last_promotion_date' => $validated['last_promotion_date'],
                    'highest_mandatory_training_date' => $validated['highest_mandatory_training_date'],
                    'eligibility_id' => $validated['eligibility_id'],
                ]
            );

            $training = $personnel->trainings()->first();

            if (! empty($validated['course_id'])) {
                if ($training) {
                    $training->update([
                        'course_id' => $validated['course_id'],
                        'completion_date' => $validated['completion_date'],
                    ]);
                } else {
                    $personnel->trainings()->create([
                        'course_id' => $validated['course_id'],
                        'completion_date' => $validated['completion_date'],
                    ]);
                }
            } elseif ($training) {
                $training->delete();
            }

            $firearm = $personnel->firearms()->first();

            if (! empty($validated['firearm_id'])) {
                if ($firearm) {
                    $firearm->update([
                        'firearm_id' => $validated['firearm_id'],
                        'serial_number' => $validated['serial_number'],
                    ]);
                } else {
                    $personnel->firearms()->create([
                        'firearm_id' => $validated['firearm_id'],
                        'serial_number' => $validated['serial_number'],
                    ]);
                }
            } elseif ($firearm) {
                $firearm->delete();
            }
        });

        return response()->json([
            'message' => 'Personnel record updated.',
        ]);
    }

    public function destroy(int $personnelId): JsonResponse
    {
        $personnel = Personnel::query()->findOrFail($personnelId);
        $personnel->delete();

        return response()->json([
            'message' => 'Personnel record deleted.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'fname' => ['required', 'string', 'max:255'],
            'mname' => ['nullable', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'suffix_name' => ['nullable', 'string', 'max:50'],

            'birthday' => ['nullable', 'date'],
            'contact_number' => ['nullable', 'string', 'max:30'],
            'weight' => ['nullable', 'numeric', 'min:1', 'max:500'],

            'rank_id' => ['required', 'integer', 'exists:ranks,rank_id'],
            'badge_no' => ['nullable', 'string', 'max:255'],
            'payslip_account' => ['nullable', 'string', 'max:255'],
            'date_entered_service' => ['nullable', 'date'],
            'last_promotion_date' => ['nullable', 'date'],
            'highest_mandatory_training_date' => ['nullable', 'date'],
            'eligibility_id' => ['nullable', 'integer', 'exists:eligibility_types,eligibility_id'],

            'course_id' => ['nullable', 'integer', 'exists:courses,course_id'],
            'completion_date' => ['nullable', 'date', 'required_with:course_id'],

            'firearm_id' => ['nullable', 'integer', 'exists:firearms,firearm_id', 'required_with:serial_number'],
            'serial_number' => ['nullable', 'string', 'max:255', 'required_with:firearm_id'],
        ]);
    }

    private function buildFullName(
        ?string $fname,
        ?string $mname,
        ?string $lname,
        ?string $suffixName,
        ?string $fallback,
    ): string {
        $parts = array_filter([
            $fname,
            $mname,
            $lname,
        ], fn ($value) => filled($value));

        $fullName = implode(' ', $parts);

        if (filled($suffixName)) {
            $fullName .= ', '.$suffixName;
        }

        if (blank($fullName) && filled($fallback)) {
            return $fallback;
        }

        return trim($fullName);
    }
}
