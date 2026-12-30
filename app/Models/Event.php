<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'speaker_id',
        'judul',
        'kategori',
        'durasi',
        'deskripsi',
        'materi',
    ];

    public function speaker()
    {
        return $this->belongsTo(Speaker::class);
    }
}