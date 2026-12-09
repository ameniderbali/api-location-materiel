<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexMaterielRequest;
use App\Http\Resources\MaterielResource;
use App\Models\Materiel;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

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

    public function show(Materiel $materiel): MaterielResource
    {
        $materiel->load(['user', 'famille', 'activites']);

        return new MaterielResource($materiel);
    }
}
