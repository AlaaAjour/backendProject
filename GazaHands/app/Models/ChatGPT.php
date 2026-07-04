<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatGPT extends Model
{
    protected $table = 'chat_g_p_t';
    protected $fillable = ['conversation_id', 'role', 'content'];
    //relationships
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}
