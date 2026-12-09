<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Materiel extends Model
{
    /** @use HasFactory<\Database\Factories\MaterielFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'famille_id',
        'nom',
        'description',
        'prix_par_jour',
        'quantite',
        'date_achat',
        'disponible',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date_achat' => 'date',
            'disponible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function famille(): BelongsTo
    {
        return $this->belongsTo(Famille::class);
    }

    public function activites(): BelongsToMany
    {
        return $this->belongsToMany(Activite::class)->withTimestamps();
    }
}
