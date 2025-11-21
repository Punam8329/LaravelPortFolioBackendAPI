<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectsSection extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'button_text',
        'description',
        'heading'
    ];

    public function projects()
    {
        return $this->hasMany(ProjectsList::class, 'projects_section_id');
    }
}
