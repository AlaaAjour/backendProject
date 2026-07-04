<?php

namespace App\Models\Project;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use App\Models\Project\Category;
use App\Models\Project\Donation;
use App\Models\workerRequest;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'target_amount',
        'current_amount',
        'location',
        'image',
        'status',
        'start_date',
        'end_date',
    ];
    protected $casts = [
        'target_amount' => 'decimal:2',
        'current_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    //relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function images()
    {
        return $this->hasMany(ProjectImage::class);
    }

    public function updates()
    {
        return $this->hasMany(ProjectUpdate::class);
    }
    public function workRequests()
{
    return $this->hasMany(workerRequest::class);
}
}
