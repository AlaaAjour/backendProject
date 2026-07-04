<?php

namespace App\Models\Project;

use Illuminate\Database\Eloquent\Model;

class ProjectImage extends Model
{
    protected $fillable = [
        'project_id',
        'image',
    ];
    //relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
