<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MySkillListing extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'my_skill_section_id',
        'skill_name',
    ];

    // public function section()
    // {
    //     return $this->belongsTo(MySkillSection::class, 'my_skill_section_id');
    // }

    public function section()
    {
        return $this->belongsTo(MySkillSection::class);
    }
}
