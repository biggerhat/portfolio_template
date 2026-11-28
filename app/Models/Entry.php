<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entry extends Model
{
    protected $fillable = ['section', 'title', 'subtitle', 'period', 'body', 'sort_order'];

    public const SECTIONS = [
        'education' => 'Education',
        'experience' => 'Experience & activities',
        'award' => 'Awards & recognition',
        'quote' => 'Testimonials',
    ];
}
