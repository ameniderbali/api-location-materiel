<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexMaterielRequest;
use App\Http\Requests\StoreMaterielRequest;
use App\Http\Requests\UpdateMaterielRequest;
use App\Http\Resources\MaterielResource;
use App\Models\Materiel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class MaterielController extends Controller
{
    public function index(IndexMaterielRequest $request): AnonymousResourceCollection
    {
        $perPage = $request->integer('per_page', 15);

        return MaterielResource::collection(
            Materiel::query()
                ->with(['user', 'famille', 'activites'])
                ->when($request->validated('famille'), fn ($query, string $slug) => $query->whereRelation('famille', 'slug', $slug))
                ->latest('id')
                ->paginate($perPage)
        );
    }

    public function store(StoreMaterielRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $activites = $validated['activites'] ?? [];
        unset($validated['activites']);

        $materiel = $request->user()->materiels()->create($validated);
        $materiel->activites()->sync($activites);
        $materiel->load(['user', 'famille', 'activites']);

        return (new MaterielResource($materiel))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Materiel $materiel): MaterielResource
    {
        $materiel->load(['user', 'famille', 'activites']);

        return new MaterielResource($materiel);
    }

    public function update(UpdateMaterielRequest $request, Materiel $materiel): MaterielResource
    {
        $validated = $request->validated();
        $activites = $validated['activites'] ?? [];
        unset($validated['activites']);

        $materiel->update($validated);
        $materiel->activites()->sync($activites);
        $materiel->load(['user', 'famille', 'activites']);

        return new MaterielResource($materiel);
    }

    public function destroy(Materiel $materiel): Response
    {
        Gate::authorize('delete', $materiel);

        $materiel->delete();

        return response()->noContent();
    }
}
