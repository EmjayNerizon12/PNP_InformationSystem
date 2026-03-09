<?php

namespace App\Http\Controllers;

use App\Models\Dropdown\Course;
use App\Models\Dropdown\EligibilityType;
use App\Models\Dropdown\Firearm;
use App\Models\Dropdown\Rank;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class DropdownCrudController extends Controller
{
    /**
     * @return array<string, array{label: string, model: class-string<Model>}>
     */
    private function typeMap(): array
    {
        return [
            'ranks' => [
                'label' => 'Ranks',
                'model' => Rank::class,
            ],
            'eligibility-types' => [
                'label' => 'Eligibility Types',
                'model' => EligibilityType::class,
            ],
            'courses' => [
                'label' => 'Courses',
                'model' => Course::class,
            ],
            'firearms' => [
                'label' => 'Firearms',
                'model' => Firearm::class,
            ],
        ];
    }

    /**
     * @return array{label: string, model: class-string<Model>}
     */
    private function resolveType(string $type): array
    {
        $map = $this->typeMap();

        if (! isset($map[$type])) {
            throw new NotFoundHttpException('Dropdown type not found.');
        }

        return $map[$type];
    }

    public function index(string $type)
    {
        $meta = $this->resolveType($type);

        return view('dropdowns.index', [
            'type' => $type,
            'label' => $meta['label'],
            'types' => $this->typeMap(),
        ]);
    }

    public function items(string $type): JsonResponse
    {
        $meta = $this->resolveType($type);
        $modelClass = $meta['model'];
        /** @var Model $model */
        $model = new $modelClass();
        $key = $model->getKeyName();

        $items = $modelClass::query()
            ->orderBy('name')
            ->get([$key, 'name', 'created_at', 'updated_at']);

        return response()->json(['data' => $items]);
    }

    public function store(Request $request, string $type): JsonResponse
    {
        $meta = $this->resolveType($type);
        $modelClass = $meta['model'];
        /** @var Model $model */
        $model = new $modelClass();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique($model->getTable(), 'name'),
            ],
        ]);

        $item = $modelClass::query()->create($validated);

        return response()->json([
            'message' => $meta['label'].' record created.',
            'data' => $item,
        ], 201);
    }

    public function update(Request $request, string $type, int $id): JsonResponse
    {
        $meta = $this->resolveType($type);
        $modelClass = $meta['model'];
        /** @var Model $model */
        $model = new $modelClass();
        $key = $model->getKeyName();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique($model->getTable(), 'name')->ignore($id, $key),
            ],
        ]);

        $item = $modelClass::query()->findOrFail($id);
        $item->update($validated);

        return response()->json([
            'message' => $meta['label'].' record updated.',
            'data' => $item,
        ]);
    }

    public function destroy(string $type, int $id): JsonResponse
    {
        $meta = $this->resolveType($type);
        $modelClass = $meta['model'];

        $item = $modelClass::query()->findOrFail($id);

        try {
            $item->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Cannot delete this record because it is already used by personnel records.',
            ], 422);
        }

        return response()->json([
            'message' => $meta['label'].' record deleted.',
        ]);
    }
}
