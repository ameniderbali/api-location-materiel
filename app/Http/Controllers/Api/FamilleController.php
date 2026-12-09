<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FamilleResource;
use App\Models\Famille;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class FamilleController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return FamilleResource::collection(
            Famille::query()
                ->withCount('materiels')
                ->orderBy('name')
                ->get()
        );
    }

    public function show(Famille $famille): FamilleResource
    {
        $famille->loadCount('materiels');

        return new FamilleResource($famille);
    }
}
