<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterielResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nom' => $this->nom,
            'description' => $this->description,
            'prix_par_jour' => $this->prix_par_jour,
            'quantite' => $this->quantite,
            'date_achat' => $this->date_achat?->toIso8601String(),
            'disponible' => $this->disponible,
            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),
            'famille' => new FamilleResource($this->whenLoaded('famille')),
            'activites' => ActiviteResource::collection($this->whenLoaded('activites')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
