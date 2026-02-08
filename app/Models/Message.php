<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    /**
     * Ang mga attributes na ito ay pwedeng i-save nang sabay-sabay (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'content', 
    ];
}
