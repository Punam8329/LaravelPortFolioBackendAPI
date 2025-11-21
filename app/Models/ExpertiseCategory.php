<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class ExpertiseCategory extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'expertise_section_id',
        'category_name',
        'category_description',
        'category_logo'
    ];

    // public function section()
    // {
    //     return $this->belongsTo(ExpertiseSection::class, 'expertise_section_id');
    // }

    protected $appends = ['category_logo_url'];

    public function getCategoryLogoUrlAttribute()
    {
        return $this->category_logo ? url($this->category_logo) : null;
    }

    public function section()
    {
        return $this->belongsTo(ExpertiseSection::class);
    }
}
