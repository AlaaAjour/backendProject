<?php

namespace App\Models;

use App\Models\Project\Project;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class workerRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_id',
        'project_id',
        'message',
        'status',
    ];

    /**
     * العامل الذي أرسل الطلب
     */
    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    /**
     * المشروع المطلوب العمل فيه
     */
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
