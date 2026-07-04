<?php

namespace App\Models\Project;

use Illuminate\Database\Eloquent\Model;

class ProjectUpdate extends Model
{
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'progress_percentage',
    ];
    //relationships
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
