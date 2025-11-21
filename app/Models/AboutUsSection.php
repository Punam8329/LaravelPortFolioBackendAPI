<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AboutUsSection extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by',
        'badge_label',
        'heading',
        'description',
        'button_text',
        'total_experience',
        'projects_completed',
        'happy_clients',
        'banner_image',
    ];

    protected $appends = ['banner_image_url'];

    // 🔹 Auto full image URL
    public function getBannerImageUrlAttribute()
    {
        return $this->banner_image ? url($this->banner_image) : null;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
}
