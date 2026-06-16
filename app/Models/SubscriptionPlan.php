<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'price', 'interval',
        'ai_chat_limit', 'ai_story_limit', 'is_active', 'features',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'features'  => 'array',
        'price'     => 'decimal:2',
    ];

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
