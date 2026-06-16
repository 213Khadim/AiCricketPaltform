<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AIUsageLog extends Model
{
    protected $table = 'ai_usage_logs';

    protected $fillable = ['user_id', 'ip_address', 'type', 'query', 'tokens_used', 'used_at'];

    protected $casts = ['used_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
