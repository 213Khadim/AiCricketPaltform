<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    protected $fillable = [
        'category_id', 'admin_id', 'title', 'slug', 'excerpt', 'body',
        'emoji', 'status', 'views', 'read_time', 'is_featured',
        'meta_title', 'meta_description',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}
