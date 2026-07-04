<?php

namespace App\Models\Project;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'description',
        'icon',
    ];
    //relationships
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
