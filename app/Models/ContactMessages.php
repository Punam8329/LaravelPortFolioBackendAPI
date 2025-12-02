<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ContactMessages extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'contact_section_id',
        'first_name',
        'last_name',
        'email',
        'contact_number',
        'message',
        'read_status'
    ];

    public function section()
    {
        return $this->belongsTo(ContactSection::class, 'contact_section_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
