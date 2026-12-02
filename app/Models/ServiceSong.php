<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceSong extends Model
{
    protected $table = 'service_songs';

    protected $fillable = ['song_title', 'service_on', 'song_key', 'moment', 'order_no', 'rehearsed', 'chart_note'];

    protected $casts = ['service_on' => 'date', 'rehearsed' => 'boolean'];
}
