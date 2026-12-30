<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Speaker extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'expertise',
        'institution',
        'portfolio_link',
    ];
}
public function event()
{
    return $this->belongsTo(Event::class, 'event_id');
}
