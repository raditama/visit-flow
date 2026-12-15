<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Entity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'segment' => ['nullable', Rule::in(['B2G', 'B2B'])],
            'status' => ['nullable', Rule::in(['NOT_VISITED', 'VISITED'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string', 'max:200'],
        ]);

        $activities = Activity::with([
            'entity',
            'sales:id,name',
        ])
            ->where('sales_id', Auth::id())
            ->when(
                $request->segment,
                fn ($query, $segment) =>
                    $query->where('segment', $segment)
            )
            ->when(
                $request->status,
                fn ($query, $status) =>
                    $query->where('status', $status)
            )
            ->when(
                $request->from,
                fn ($query, $from) =>
                    $query->where('visit_date', '>=', $from)
            )
            ->when(
                $request->to,
                fn ($query, $to) =>
                    $query->where('visit_date', '<=', $to)
            )
            ->when(
                $request->search,
                fn ($query, $search) =>
                    $query->whereHas('entity', function ($entityQuery) use ($search) {
                        $entityQuery->where('name', 'like', "%{$search}%");
                    })
            )
            ->orderBy('visit_date', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'data' => $activities->map(fn ($activity) => [
                'id' => $activity->id,
                'entityId' => $activity->entity_id,
                'segment' => $activity->segment,
                'visitDate' => $activity->visit_date->format('Y-m-d'),
                'status' => $activity->status,

                'entity' => [
                    'id' => $activity->entity->id,
                    'name' => $activity->entity->name,
                    'type' => $activity->entity->type,
                    'segment' => $activity->entity->segment,
                    'region' => $activity->entity->region,
                ],

                'sales' => [
                    'id' => $activity->sales->id,
                    'name' => $activity->sales->name,
                ],
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'entityId' => ['required', 'integer', 'exists:entities,id'],
            'segment' => ['required', Rule::in(['B2G', 'B2B'])],
            'visitDate' => ['required', 'date_format:Y-m-d'],
        ]);

        $entity = Entity::findOrFail($validated['entityId']);

        if ($entity->segment !== $validated['segment']) {
            return response()->json([
                'message' => 'Segment tidak sesuai dengan entitas yang dipilih.',
            ], 422);
        }

        $activity = Activity::create([
            'entity_id' => $entity->id,
            'sales_id' => Auth::id(),
            'segment' => $validated['segment'],
            'visit_date' => $validated['visitDate'],
            'status' => 'NOT_VISITED',
        ]);

        $activity->load([
            'entity',
            'sales:id,name',
        ]);

        return response()->json([
            'message' => 'Visit plan berhasil ditambahkan.',
            'data' => $activity,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['NOT_VISITED', 'VISITED']),
            ],
        ]);

        $activity = Activity::where('sales_id', Auth::id())
            ->findOrFail($id);

        $activity->update([
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Status kunjungan berhasil diperbarui.',
            'data' => [
                'id' => $activity->id,
                'status' => $activity->status,
            ],
        ]);
    }
}