<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MySkillSection extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'heading', 'description', 'experience_headline', 'button_text', 'upload_resume'];

    // public function skillCategories()
    // {
    //     return $this->hasMany(MySkillListing::class, 'my_skill_section_id');
    // }

    protected $appends = ['resume_url'];

    public function getResumeUrlAttribute()
    {
        return $this->upload_resume ? url($this->upload_resume) : null;
    }

    public function skills()
    {
        return $this->hasMany(MySkillListing::class);
    }
    
}
