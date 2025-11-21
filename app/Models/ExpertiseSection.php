<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpertiseSection extends Model
{
    //
    use HasFactory;

    protected $fillable = ['user_id', 'heading', 'description'];

    // public function categories()
    // {
    //     return $this->hasMany(ExpertiseCategory::class, 'expertise_section_id');
    // }

    public function categories()
    {
        return $this->hasMany(ExpertiseCategory::class);
    }

}
