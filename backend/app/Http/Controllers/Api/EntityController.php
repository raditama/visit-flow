<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Entity;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EntityController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'segment' => ['nullable', Rule::in(['B2G', 'B2B'])],
            'search' => ['nullable', 'string', 'max:200'],
        ]);

        $query = Entity::query()
            ->when(
                $request->segment,
                fn ($query, $segment) =>
                    $query->where('segment', $segment)
            )
            ->when(
                $request->search,
                fn ($query, $search) =>
                    $query->where('name', 'like', "%{$search}%")
            );

        $entities = (clone $query)
            ->where('source', 'MASTER')
            ->orderBy('name')
            ->get();

        if ($entities->isEmpty()) {
            $entities = (clone $query)
                ->where('source', 'HISTORY')
                ->orderBy('name')
                ->get();
        }

        $entities = $entities
            ->unique(fn ($entity) =>
                strtolower($entity->name) . '|' .
                strtolower($entity->type) . '|' .
                $entity->segment
            )
            ->values();

        return response()->json([
            'data' => $entities->map(fn ($entity) => [
                'id' => $entity->id,
                'name' => $entity->name,
                'type' => $entity->type,
                'segment' => $entity->segment,
                'region' => $entity->region,
            ]),
        ]);
    }
}