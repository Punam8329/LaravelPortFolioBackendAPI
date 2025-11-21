<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProjectsList extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'projects_section_id',
        'project_name',
        'project_image',
        'project_url',
        'project_country',
        'project_description'
    ];

    // public function section()
    // {
    //     return $this->belongsTo(ProjectsSection::class, 'projects_section_id');
    // }

    protected $appends = ['project_image_url'];

    public function getProjectImageUrlAttribute()
    {
        return $this->project_image ? url($this->project_image) : null;
    }

    public function section()
    {
        return $this->belongsTo(ProjectsSection::class, 'projects_section_id');
    }
    
}
