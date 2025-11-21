<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HeroBanner extends Model
{
    //
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'heading',
        'subheading',
        'description',
        'banner_image',
        'emp_id',
        'twitter',
        'instagram',
        'linkedin',
        'reddit',
        'button_text',
        'modal_video',
        'created_by'
    ];

    // Automatically append banner_image_url in the response
    protected $appends = ['banner_image_url', 'modal_video_url'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // 🔹 Accessor to add full URL for image
    public function getBannerImageUrlAttribute()
    {
        return $this->banner_image ? url($this->banner_image) : null;
    }

    /**
     * Accessor for modal video full URL
     */
    public function getModalVideoUrlAttribute()
    {
        return $this->modal_video ? url($this->modal_video) : null;
    }
}
