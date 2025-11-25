<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Post extends Model
{
    # Modulos de factory
    use HasFactory, Notifiable;


    protected $fillable = [
        'title',
        'content',
        'user_id'
    ];
}
