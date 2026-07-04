<?php

namespace App\Models\Project;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'details',
        'requested_amount',
        'current_amount',
        'location',
        'image',
        'start_date',
        'end_date',
        'status',
        'admin_note',
    ];
    //cast the requested_amount and current_amount to decimal with 2 decimal places, and start_date and end_date to date format
    protected $casts = [
        'requested_amount' => 'decimal:2',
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
}
