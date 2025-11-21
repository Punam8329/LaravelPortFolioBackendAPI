<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactSection extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'heading',
        'description',
        'button_text',
        'footer_title',
        'footer_description',
        'footer_email',
        'footer_phone',
        'footer_location'
    ];

    public function contactMessages()
    {
        return $this->hasMany(ContactMessages::class, 'contact_section_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
